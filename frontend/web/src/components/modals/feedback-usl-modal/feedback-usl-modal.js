//import FormFeedback from '~/components/form-feedback/form-feedback.vue'
import SimpleVueValidation from 'simple-vue-validator'
import http from '../../../services/http'
import vClickOutside from 'v-click-outside'

const Validator = SimpleVueValidation.Validator

export default {
  name: "feedback-usl-modal",
  components:{
    vClickOutside,
   // FormFeedback,
  },
  props: {
    data: {
      type: String,
    },
    productName: {
      type: String,
      required: false,
    },
  },
  data() {
    return {
      message: {title: '', text: ''},
      showMessageFlag: false,
      showHideForm: true,
      phoneMask: '+#(###)###-##-##',
      formData: {
        nazvanie_zayvki: '',
        name: '',
        company: '',
        city: '',
        office: this.$t('OFFICES.0'),
        phone: '',
        subject: '',
        message: '',
        email: '',
      },
    }
  },
  validators: {
    "formData.name": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_NAME_REQUIRED'))
        .regex('^[-а-яА-яa-zA-z\\s]+$', this.$t('REGISTRATION_FORM_ERROR_NAME_REGEX'))
        .lengthBetween(2, 60, this.$t('REGISTRATION_FORM_ERROR_NAME_LENGTH'))
    },
     "formData.company": function(value) {
        return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_COMPANY_REQUIRED'))
        .lengthBetween(2, 500, this.$t('REGISTRATION_FORM_ERROR_COMPANY_LENGTH'))
    },
    "formData.phone": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_PHONE_REGEX'))
        .lengthBetween(16, 18, this.$t('REGISTRATION_FORM_ERROR_PHONE_LENGTH'))
    },
    "formData.email": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_EMAIL_REQUIRED'))
        .regex('^([a-z0-9_-]+\\.)*[a-z0-9_-]+@[a-z0-9_-]+(\\.[a-z0-9_-]+)*\\.[a-z]{2,}$', this.$t('REGISTRATION_FORM_ERROR_EMAIL_REGEX'))
    },
  //  "formData.subject": function(value) {
  //    return Validator.value(value)
  //      .required(this.$t('REGISTRATION_FORM_ERROR_COMPANY_REQUIRED'))
  //      .lengthBetween(2, 500, this.$t('REGISTRATION_FORM_ERROR_COMPANY_LENGTH'))
  //  },
  //  "formData.city": function(value) {
 //     return Validator.value(value).required()
 //   },
    "formData.message": function(value) {
      return Validator.value(value).required()
    },
  },
  directives: {
    clickOutside: vClickOutside.directive
  },
  methods: {
    closeModal() {
      this.$emit('closeModal')
    },
    externalClick(event) {
      this.closeModal()
     // console.log('External click. Event: ', event)
    },
    sendForm(event) {
      //Блокируем кнопку
      this.showMessageFlag = false
      let button = event.currentTarget.classList
      button.add('stopPointer')
      this.$validate()
        .then((success) => {
          if (success) {
            //console.log('this.$route.params', this.$route.params)
            var sendData = new FormData
            sendData.append('name', this.formData.name)
             sendData.append('city', this.formData.city = '')
             sendData.append('nazvanie_zayvki', 'консультация технолога')
             sendData.append('company', this.formData.company)

            if (typeof this.$store.state.catalog !== 'undefined') {
              if (typeof this.$store.state.catalog.currentCategory.id !== 'undefined') {
                sendData.append('category_id', this.$store.state.catalog.currentCategory.id)
              }
              if (typeof this.$store.state.catalog.currentDepartament.id !== 'undefined') {
                sendData.append('departament_id', this.$store.state.catalog.currentDepartament.id)
              }
              if (typeof this.$store.state.catalog.currentProduct.id !== 'undefined') {
                sendData.append('product_id', this.$store.state.catalog.currentProduct.id)
              }
            }
             
            sendData.append('office', this.formData.office='')
            sendData.append('phone', this.formData.phone.replace(/[^0-9]/g, ''))
            sendData.append('subject', this.formData.subject='')
            sendData.append('email', this.formData.email)
            sendData.append('message', this.formData.message)
            this.$axios.$post('/feedback', sendData).then((data) => {
              this.message = {
                text: this.$t('SENT_REQUEST_PRODUCT'),
              }
              this.showMessageFlag = true
              button.remove('stopPointer')
              
              this.formData.subject = ''
              this.formData.message = ''
              
              this.showHideForm = false
              
              window.scrollTo(0, top)
              if (this.$metrika) this.$metrika.reachGoal('any_form')
            }).catch((data) => {
              this.message = {
                text: data.message,
              }
              this.showMessageFlag = true
              button.remove('stopPointer')
            //  this.formData.message = ''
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
    showBlock : function(){
      this.showHideForm = !this.showHideForm
      this.showMessageFlag = !this.showMessageFlag
    },
    mounted() {
      this.formData.subject = this.formData.subject ? this.formData.subject : this.productName
  
  
    },

  },
  
}
