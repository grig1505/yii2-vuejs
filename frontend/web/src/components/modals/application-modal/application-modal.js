import DropDown from '~/components/dropdown/dropdown.vue'
import {validationReg} from '../../../conts/validators'
import SimpleVueValidation from 'simple-vue-validator'
import http from "../../../services/http"
import scrollContainer from '@/components/scroll/scroll.vue'
// import {dictionary} from './dictionary'

const Validator = SimpleVueValidation.Validator


export default {
  name: "application-modal",
  props: ['hide', 'managerData'],
  components: {
    DropDown,
    scrollContainer,
  },
  data() {
    return {
      message: {title: '', text: ''},
      showMessageFlag: false,
      phoneMask: '+#(###)###-##-##',
      //Флаги открытия меню DropDown
      dropDownsFlags: {
        type: false,
        country: false,
      },
      //Отображение DropDown
      userWrite: {
        country: '',
        type: '',
      },

      formData: {
        type: '',
        position: '',
        country: '',
        city: '',
        phone: '',
        email: '',
        name: '',
        company: '',
        message: '',
        password: '',
        passwordAgain: '',
      },
    }
  },
  //Валидация
  validators: {
    "formData.type": function(value) {
      return Validator.value(value).required(this.$t('REGISTRATION_FORM_ERROR_TYPE_REQUIRED'))
    },
    "formData.name": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_NAME_REQUIRED'))
        .regex('^[-а-яА-яa-zA-z\\s]+$', this.$t('REGISTRATION_FORM_ERROR_NAME_REGEX'))
        .lengthBetween(2, 60, this.$t('REGISTRATION_FORM_ERROR_NAME_LENGTH'))
    },
    "formData.position": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_POSITION_REQUIRED'))
        .lengthBetween(2, 60, this.$t('REGISTRATION_FORM_ERROR_POSITION_LENGTH'))
    },
    "formData.email": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_EMAIL_REQUIRED'))
        .regex(validationReg.emailString, this.$t('REGISTRATION_FORM_ERROR_EMAIL_REGEX'))
        .maxLength(40, this.$t('REGISTRATION_FORM_ERROR_EMAIL_REGEX'))
        .custom(() => {
          //Проверяем уникальность email
          if (validationReg.email.test(this.formData.email)) {
            var params = {email: this.formData.email}
            return  this.$axios.$get('/verification', {params}).then((resp) => {
            }).catch((error) => {
              //Возвращаем ошибку в случае не уникальности
              return this.$t('REGISTRATION_FORM_ERROR_EMAIL_DUPLICATE')
            })
          }

        })
    },
    "formData.password": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_PASSWORD_REQUIRED'))
        .lengthBetween(6, 60, this.$t('REGISTRATION_FORM_ERROR_PASSWORD_REGEX'))
    },
    "formData.passwordAgain": function(value) {
      return Validator.value(value).required(this.$t('REGISTRATION_FORM_ERROR_PASSWORD_AGAIN_REQUIRED'))
        .custom(() => {
          if (this.formData.password !== this.formData.passwordAgain) {
            return this.$t('REGISTRATION_FORM_ERROR_PASSWORD_AGAIN_DUPLICATE')
          }
        })
    },
    "formData.phone": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_PHONE_REGEX'))
        .lengthBetween(16, 18, this.$t('REGISTRATION_FORM_ERROR_PHONE_LENGTH'))
    },
    "formData.country": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_COUNTRY_REQUIRED'))
    },
    "formData.city": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_CITY_REQUIRED'))
    },
    "formData.company": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_COMPANY_REQUIRED'))
        .lengthBetween(2, 500, this.$t('REGISTRATION_FORM_ERROR_COMPANY_LENGTH'))
    },
    // "formData.message": function(value) {
    //   return Validator.value(value).required()
    // },
  },
  methods: {
    //Смена маски телефона для разных форматов
    changeMask() {
      if (this.formData.phone.length >= 16) this.phoneMask = '+#(###)###-##-##'
      if (this.formData.phone.length === 17) this.phoneMask = '+##(###)###-##-##'
      if (this.formData.phone.length >= 18) this.phoneMask = '+###(###)###-##-##'
    },
    closeModal() {
      this.$emit('closeModal')
    },
    openDropDown(type) {
      this.dropDownsFlags[type] = true
      document.addEventListener('mouseup', this.closeDd)
    },
    login() {
      this.$router.push('/registration?tab=authorization')
      this.closeModal()
    },
    closeDd() {
      setTimeout(()=>{
        this.dropDownsFlags ={
          type: false,
          country: false,
        }
        document.removeEventListener('mouseup', this.closeDd)
      },100)

    },
    showMessage() {

    },
    sendForm(event) {
      //Блокируем кнопку
      var button = event.currentTarget.classList
      button.add('stopPointer')
      this.$validate()
        .then((success) => {
          if (success) {
            var sendData = {
              type: this.formData.type,
              name: this.formData.name,
              email: this.formData.email,
              //На сервере телефон храниться ввиде цисла(удаляем скобки, дефисы и т.д.)
              phone: this.formData.phone.replace(/[^0-9]/g, ''),
              country: this.formData.country,
              city: this.formData.city,
              company: this.formData.company,
              sphere: 1,
              password: this.formData.password,
              position: this.formData.position,
              message: this.formData.message,
            }
            var sendFormData = new FormData
            for (var key in sendData) {
              sendFormData.append(key, sendData[key])
            }
            this.$axios.$post('/registration', sendFormData).then(() => {
              this.$emit('sendSuccess', {
                title: this.$t('REGISTRATION_FORM_MESSAGE_SUCCESS_TITLE'),
                text: this.$t('REGISTRATION_FORM_MESSAGE_SUCCESS_TEXT'),
              })
              button.remove('stopPointer')
            }).catch((data) => {
              this.message = {
                title: this.$t('REGISTRATION_FORM_MESSAGE_ERROR_TITLE'),
                text: data.message,
              }
              this.showMessageFlag = true
              button.remove('stopPointer')
            })
          } else {
            if (this.validation.errors.length) {
              var text = ''
              //Формируем тело подсказки
              for (var key in this.validation.errors) {
                text += '<p>' + this.validation.errors[key].message + '</p>'
              }

              this.message = {
                title: this.$t('REGISTRATION_FORM_MESSAGE_ERROR_TITLE'),
                text: text,
              }
              this.showMessageFlag = true
            }
            button.remove('stopPointer')
          }
        })
    },
    dropDownSelect(type, data) {
      this.dropDownsFlags[type] = false
      this.userWrite[type] = data.data
      this.formData[type] = data.id
    },
    openUserAgreement() {
      this.$emit('openUserAgreement')
    },

  },
  computed: {
    countriesDropDown() {
      return this.$store.state.registrationData.country
    },
    typeDropDown() {
      return this.$store.state.registrationData.type
    },
  },
  created() {
    this.$store.dispatch('registrationData/getCountries')
    this.$store.dispatch('registrationData/getTypes')
  },

}
