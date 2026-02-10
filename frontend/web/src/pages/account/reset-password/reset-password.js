import SimpleVueValidation from 'simple-vue-validator'
import http from '../../../services/http'
import {validationReg} from "../../../conts/validators"
// import {dictionary} from "./dictionary"
const Validator = SimpleVueValidation.Validator

export default {
  name: "index",
  data(){
    return{
      token:'',
      message:null,
      formData:{
        password:'',
        passwordAgain:'',
      },

    }
  },
  validators:{
    "formData.password": function(value) {
      return Validator.value(value)
        .required(this.$t('RESET_PASSWORD_FORM_ERROR_PASSWORD_REQUIRED'))
        .lengthBetween(6, 60,this.$t('RESET_PASSWORD_FORM_ERROR_PASSWORD_REGEX'))
    },
    "formData.passwordAgain": function(value) {
      return Validator.value(value).required(this.$t('RESET_PASSWORD_FORM_ERROR_PASSWORD_AGAIN_REQUIRED'))
        .custom( ()=> {
          if(this.formData.password !== this.formData.passwordAgain){
            return this.$t('RESET_PASSWORD_FORM_ERROR_PASSWORD_AGAIN_DUPLICATE')
          }
        })
    },
  },
  methods:{
    openModal(type,message){
      this.$nuxt.$emit('OPEN-MODAL',{type:type,message})
    },
    send(event){
      //Блокируем кнопку
      var button = event.currentTarget.classList
      button.add('stopPointer')
      this.$validate()
        .then( (success)=> {
          if (success) {
            var sendData =  new FormData
            sendData.append('password', this.formData.password)
            sendData.append('token',this.token)
            this.$axios.$post('/user/change-password',sendData).then(()=>{
              this.message='success'
              button.remove('stopPointer')
            }).catch((e)=>{
              this.message='error'
              // button.remove('stopPointer')

            })
          }else{
            //Выводим подсказку для заполнения формы
            if(this.validation.errors.length){
              var text = ''
              //Формируем тело подсказки
              for (var key in this.validation.errors){
                text += '<p>'+this.validation.errors[key].message + '</p>'
              }
              var message = {
                title: this.$t('ERROR_TITLE'),
                text: text,
              }
              this.openModal('message', message)
            }
            button.remove('stopPointer')

          }
        })
    },
  },
  created(){
    //Добавляем слова в глобальный словарь
    // this.$nuxt.$emit('SET-DICTIONARY',dictionary)
    if(this.$route.query.token){
      this.token = this.$route.query.token
    }else{
      this.$router.replace('/')
    }
  },
}
