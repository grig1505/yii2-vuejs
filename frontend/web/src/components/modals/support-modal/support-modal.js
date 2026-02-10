import SimpleVueValidation from 'simple-vue-validator'
import {validationReg} from "../../../conts/validators"
import http from "../../../services/http"
// import {dictionary} from './dictionary'


const Validator = SimpleVueValidation.Validator
export default {
  http,
  name: "support-modal",
  data() {
    return {
      formData:{
        email:'',
        message:'',
        nazvanie_zayvki: 'помощь с сайтом',
      },
      file: null,
    }
  },
  validators:{
    "formData.email": function(value) {
      return Validator.value(value).required().regex(validationReg.emailString).maxLength(40)
    },
    "formData.message": function(value) {
      return Validator.value(value).required()
    },
  },
  methods:{
    send(event){
      //Блокируем кнопку
      var button = event.currentTarget.classList
      button.add('stopPointer')
      this.$validate()
        .then( (success)=> {
          if(success){
            var sendData = new FormData()
            sendData.append('email',this.formData.email)
            sendData.append('message',this.formData.message)
            sendData.append('nazvanie_zayvki', this.formData.nazvanie_zayvki)
            this.$axios.$post('/feedback',sendData).then((data)=>{
              this.$emit('sendSuccess',{title:this.$t('MODAL_SUPPORT_MESSAGE_TITLE'), text:this.$t('MODAL_SUPPORT_MESSAGE_TEXT')})
              button.remove('stopPointer')
              if (this.$metrika) this.$metrika.reachGoal('any_form')
            }).catch((data)=>{
              //TODO поставить перевод
              this.$emit('sendSuccess',{title:'Провал', text:'При передаче данных произошла ошибка'})

              button.remove('stopPointer')
            })
          }else{
            button.remove('stopPointer')
          }

        })
    },
    closeModal(){
      this.$emit('closeModal')
    },
  },
}
