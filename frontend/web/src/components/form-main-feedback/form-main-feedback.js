import SimpleVueValidation from 'simple-vue-validator'
import http from '../../services/http'
import CustomSelect from '~/components/custom-select/custom-select.vue'

const Validator = SimpleVueValidation.Validator

export default {
  name: 'form-main-feedback',
  props: {
    productName: {
      type: String,
      required: false,
    },
  },
  data() {
    return {
      selected: '',
      message: {title: '', text: ''},
      showMessageFlag: false,
      isActive: false,
      showHideForm: true,
      phoneMask: '+#(###)###-##-##',
      formData: {
        nazvanie_zayvki: '',
        name: '',
        company: '',
        city: '',
        office: this.$t('OFFICES'),
        phone: '',
        subject: '',
        message: '',
        email: '',
        checked: '',
      },
    }
  },
  components: {
    CustomSelect,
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
    "formData.checked": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_CHECKED_REQUIRED')).size(1)
 
    },
    "formData.office": function(value) {
      if(value == 'Выберите ближайщий офис'){
        return Validator.value(value)
          .required(this.$t('REGISTRATION_FORM_ERROR_OFFICE_REQUIRED'))
      } 
    },
    "formData.subject": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_SUBJECT_REQUIRED'))
        .lengthBetween(2, 500, this.$t('REGISTRATION_FORM_ERROR_SUBJECT_LENGTH'))
    },
    "formData.city": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_CITY_REQUIRED'))
    },
    "formData.message": function(value) {
      return Validator.value(value)
        .required(this.$t('REGISTRATION_FORM_ERROR_MESSAGE_REQUIRED'))
    },
  },
  methods: {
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
            sendData.append('city', this.formData.city)
            sendData.append('nazvanie_zayvki', 'нужна помощь в подборе аналогов химического сырья')
            if (typeof this.$store.state.catalog !== 'undefined') {
              this.$store.state.catalog.currentCategory.id = ''
              this.$store.state.catalog.currentDepartament.id = ''
              this.$store.state.catalog.currentProduct.id = ''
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
            sendData.append('company', this.formData.company)
            sendData.append('office', this.selected)
            sendData.append('phone', this.formData.phone.replace(/[^0-9]/g, ''))
            sendData.append('subject', this.formData.subject)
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
              if (this.$metrika) this.$metrika.reachGoal('any_form')
            }).catch((data) => {
              this.message = {
                text: data.message,
              }
              this.showMessageFlag = true
              button.remove('stopPointer')
              this.formData.message = ''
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
    toggle: function(e){
      return this.isActive = (this.isActive != e.target) ? e.target : false
    },
  },
  mounted() {
    this.formData.subject = this.formData.subject ? this.formData.subject : this.productName

  },
  watch: {
    'productName'() {
      this.formData.subject = this.productName ? this.productName : this.formData.subject
    },
  },
}
