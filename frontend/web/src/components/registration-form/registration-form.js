import SimpleVueValidation from 'simple-vue-validator'

import {validationReg} from '../../conts/validators'
import DropDown from '~/components/dropdown/dropdown.vue'
import http from '../../services/http'
import modal from '~/components/modals/modal.vue'
import {cookiesService} from '../../services/cookies-service'
// import {dictionary} from './dictionary'


const Validator = SimpleVueValidation.Validator
export default {
  http,
  name: "registration-form",
  components:{
    DropDown,
    modal,
  },
  data() {
    return {
      //Флаг формы
      activeForm: 'registration',
      //Данные для модальных окон
      modalType:'',
      modalFlag:false,
      //Текст модального сообщения
      message : {
        title: '',
        text: '',
      },
      phoneMask:'+#(###)###-##-##',
      //Флаг ошибки при авторизации
      authError:false,
      //Данные ввода авторизации
      authorizationFormData:{
        password:'',
        email:'',
      },
      //Данные для фильтра drop-down
      userWrite:{
        country:'',
        sphere:'',
      },
      //Данные регистрации
      formData: {
        name: '',
        email: '',
        phone: '',
        country: '',
        city: '',
        company: '',
        sphere: '',
        password: '',
        passwordAgain: '',
        position:'',
      },
      //Флаги фокуса для раскрытия drop-down
      focus:{
        country: false,
        sphere:false,
      },
    }
  },

  validators: {
    "formData.name": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_NAME_REQUIRED'))
        .regex('^[-а-яА-яa-zA-z\\s]+$',this.$t('REGISTRATION_FORM_ERROR_NAME_REGEX') )
        .lengthBetween(2, 60,this.$t('REGISTRATION_FORM_ERROR_NAME_LENGTH'))
    },
    "formData.position": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_POSITION_REQUIRED'))
        .lengthBetween(2, 60,this.$t('REGISTRATION_FORM_ERROR_POSITION_LENGTH'))
    },
    "formData.email": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_EMAIL_REQUIRED'))
        .regex(validationReg.emailString,this.$t('REGISTRATION_FORM_ERROR_EMAIL_REGEX'))
        .maxLength(40,this.$t('REGISTRATION_FORM_ERROR_EMAIL_REGEX'))
        .custom(()=>{
        //Проверяем уникальность email
          if(validationReg.email.test(this.formData.email)){
            var params = {email:this.formData.email}
            return  this.$axios.$get('/verification',{params}).then((resp)=>{
            }).catch((error)=>{
            //Возвращаем ошибку в случае не уникальности
              return this.$t('REGISTRATION_FORM_ERROR_EMAIL_DUPLICATE')
            })
          }

        })
    },
    "formData.phone": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_PHONE_REGEX'))
        .lengthBetween(16, 18,this.$t('REGISTRATION_FORM_ERROR_PHONE_LENGTH'))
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
        .lengthBetween(2, 500,this.$t('REGISTRATION_FORM_ERROR_COMPANY_LENGTH'))
    },
    "formData.sphere": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_SPHERE_REQUIRED'))
    },
    "formData.password": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_PASSWORD_REQUIRED'))
        .lengthBetween(6, 60,this.$t('REGISTRATION_FORM_ERROR_PASSWORD_REGEX'))
    },
    "formData.passwordAgain": function(value) {
      return Validator.value(value).required(this.$t('REGISTRATION_FORM_ERROR_PASSWORD_AGAIN_REQUIRED'))
        .custom( ()=> {
          if(this.formData.password !== this.formData.passwordAgain){
            return this.$t('REGISTRATION_FORM_ERROR_PASSWORD_AGAIN_DUPLICATE')
          }
        })
    },
  },
  methods: {
    back() {
      this.$emit('back')
    },
    //Смена маски телефона для разных форматов
    changeMask(){
      if(this.formData.phone.length>=16)  this.phoneMask = '+#(###)###-##-##'
      if(this.formData.phone.length===17)  this.phoneMask = '+##(###)###-##-##'
      if(this.formData.phone.length >=18) this.phoneMask = '+###(###)###-##-##'
    },
    toggleTabForm(tab) {
      this.activeForm = tab
    },
    closeDropDown(type){
      //Небольшой таймаут нужен для корректной выборки иначе смена выбора не отрабатывает
      setTimeout(()=>{
        var id = ''
        if(this.userWrite[type] && this.dropDownsOptions[type].find(item=> item.data.toLowerCase() === this.userWrite[type].toLowerCase())){
          id =  this.dropDownsOptions[type].find(item=> item.data.toLowerCase() === this.userWrite[type].toLowerCase()).id
        }
        this.focus[type]=false
        if(id){
          this.formData[type]=id
        }else{
          if(this.formData[type]){
            this.userWrite[type] = this.dropDownsOptions[type].find(item=> item.id === this.formData[type]).data
          }else{
            this.userWrite[type] = ''
          }
        }

      },200)
    },
    //Выбор из списка dropDown
    dropDownSelect(type,data){
      this.formData[type]=data.id
    },
    submit(event) {
      //Блокируем кнопку
      var button = event.currentTarget.classList
      button.add('stopPointer')
      //Проверяем валидацию
      this.$validate()
        .then( (success)=> {
          if (success) {
            var sendData={
              name: this.formData.name,
              email: this.formData.email,
              //На сервере телефон храниться ввиде цисла(удаляем скобки, дефисы и т.д.)
              phone: this.formData.phone.replace(/[^0-9]/g,''),
              country: this.formData.country,
              city: this.formData.city,
              company: this.formData.company,
              sphere: this.formData.sphere,
              password: this.formData.password,
              position: this.formData.position,
              message:'Регистрация',
            }
            //Переводим всё в FormData
            var sendFormData = new FormData
            for (var key in sendData){
              sendFormData.append(key,sendData[key])
            }
            this.$axios.$post('/registration',sendFormData).then(()=>{
              button.remove('stopPointer')
              //Выводим сообщение об успехе

              this.message = {
                title: this.$t('REGISTRATION_FORM_MESSAGE_SUCCESS_TITLE'),
                text:  this.$t('REGISTRATION_FORM_MESSAGE_SUCCESS_TEXT'),
              }
              this.openModal('message',this.message)
              //Переопределяем callBack на закрытие модального окна.
              this.$nuxt.$on('CLOSE-MODAL',this.back)
            }).catch((error)=>{
              button.remove('stopPointer')
              //Выводим сообщение о провале

              this.message = {
                title:  this.$t('REGISTRATION_FORM_MESSAGE_ERROR_TITLE'),
                text: error.message,
              }
              this.openModal('message', this.message)
            })

          }else{
            //Выводим подсказку для заполнения формы
            if(this.validation.errors.length){
              var text = ''
              //Формируем тело подсказки
              for (var key in this.validation.errors){
                text += '<p>'+this.validation.errors[key].message + '</p>'
              }
              this.message = {
                title:  this.$t('REGISTRATION_FORM_MESSAGE_ERROR_TITLE'),
                text: text,
              }
              this.openModal('message', this.message)
            }
            button.remove('stopPointer')
          }
        })
    },
    login(event){
      //Блокируем кнопку
      var button = event.currentTarget.classList
      button.add('stopPointer')
      if(this.authorizationFormData.email && this.authorizationFormData.password){
        var params={
          password:this.authorizationFormData.password,
          email:this.authorizationFormData.email,
        }
        this.$axios.$get('/authorization',{params}).then((response)=>{
          button.remove('stopPointer')
          cookiesService.setCookie(response['Auth-Token'])
          this.$router.push(this.localePath('account'))
        }).catch((error)=>{
          this.message = {
            title: this.$t('REGISTRATION_FORM_MESSAGE_ERROR_TITLE'),
            text: error.message,
          }
          this.openModal('message', this.message)
          this.authError = true
          button.remove('stopPointer')
        })
      }else{
        button.remove('stopPointer')
      }
    },
    openModal(type,message){
      this.$nuxt.$emit('OPEN-MODAL',{type:type,message})
    },
  },

  created() {
    //Проверяем вкладку в роуте
    if(this.$route.query.tab==='authorization'){
      this.activeForm='authorization'
    }
    //Загружаем данные для dropDown
    this.$store.dispatch('registrationData/getCountries')
    this.$store.dispatch('registrationData/getSphere')
  },
  computed:{
    dropDownsOptions(){
      return {
        country:this.$store.state.registrationData.country,
        sphere:this.$store.state.registrationData.sphere,
      }
    },
  },
}
