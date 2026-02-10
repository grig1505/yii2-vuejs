import SimpleVueValidation from 'simple-vue-validator'
import {validationReg} from "../../../conts/validators"
import http from "../../../services/http"
// import {dictionary} from './dictionary'


const Validator = SimpleVueValidation.Validator
export default {
  http,
  name: "feedback-modal",
  data() {
    return {
      message: {title: '', text: ''},
      showMessageFlag: false,
      phoneMask: '+#(###)###-##-##',
      formData: {
        nazvanie_zayvki: 'Обратная связь',
        name: '',
        phone: '',
        message: '',
      },
      file: null,
    }
  },
  validators: {
    "formData.name": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_NAME_REQUIRED'))
        .regex('^[-а-яА-яa-zA-z\\s]+$', this.$t('REGISTRATION_FORM_ERROR_NAME_REGEX'))
        .lengthBetween(2, 60, this.$t('REGISTRATION_FORM_ERROR_NAME_LENGTH'))
    },
    "formData.phone": function(value) {
      return Validator.value(value)
        .lengthBetween(16, 18, this.$t('REGISTRATION_FORM_ERROR_PHONE_LENGTH'))
    },
    "formData.message": function(value) {
      return Validator.value(value).required()
    },
  },
  methods: {
    send(event) {
      //Блокируем кнопку
      this.showMessageFlag = false
      var button = event.currentTarget.classList
      button.add('stopPointer')
      this.$validate()
        .then((success) => {
          if (success) {
            var sendData = new FormData()
            sendData.append('name', this.formData.name)
            sendData.append('phone', this.formData.phone.replace(/[^0-9]/g, ''))
            sendData.append('message', this.formData.message)
            sendData.append('nazvanie_zayvki', this.formData.nazvanie_zayvki)
            this.$axios.$post('/footer-feedback', sendData).then(() => {
              this.message = {
                title: this.$t('MODAL_SUPPORT_MESSAGE_TITLE'),
              }
              this.showMessageFlag = true
              button.remove('stopPointer')
              setTimeout(()=>{
                this.$emit('closeModal')
              },3000)
            if (this.$metrika) this.$metrika.reachGoal('any_form')  
            }).catch((data) => {
              button.remove('stopPointer')
              this.message = {
                title: data.message,
              }
              this.showMessageFlag = true
            })
          } else {
            button.remove('stopPointer')
          }

        })
    },
    changeMask() {
      if (this.formData.phone.length >= 16) this.phoneMask = '+#(###)###-##-##'
      if (this.formData.phone.length === 17) this.phoneMask = '+##(###)###-##-##'
      if (this.formData.phone.length >= 18) this.phoneMask = '+###(###)###-##-##'
    },
    closeModal() {
      this.$emit('closeModal')
    },
  },
}
