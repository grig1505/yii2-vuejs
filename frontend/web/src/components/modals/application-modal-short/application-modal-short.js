import DropDown from '~/components/dropdown/dropdown.vue'
import SimpleVueValidation from 'simple-vue-validator'
import http from "../../../services/http"
// import {dictionary} from './dictionary'

const Validator = SimpleVueValidation.Validator


export default {
  name: "application-modal-short",
  props: ['hide', 'managerData'],
  components: {
    DropDown,
  },
  data() {
    return {
      typesObject: {},
      typesArray: [],
      //Флаги открытия меню DropDown
      dropDownsFlags: {
        type: false,
      },

      userWrite: {
        type: '',
      },

      formData: {
        type: '',
        message: '',
      },
    }
  },
  //Валидация
  validators: {
    "formData.type": function(value) {
      return Validator.value(value).required()
    },
    "formData.message": function(value) {
      return Validator.value(value).required()
    },
  },

  methods: {
    closeModal() {
      this.$emit('closeModal')
    },
    openDropDown(type) {
      this.dropDownsFlags[type] = true
      document.addEventListener('mouseup', this.closeDd)
    },
    dropDownSelect(type, data) {
      this.dropDownsFlags[type] = false
      this.userWrite[type] = data.data
      this.formData[type] = data.id
    },
    openUserAgreement() {
      this.$emit('openUserAgreement')
    },
    closeDd() {
      setTimeout(()=>{
        this.dropDownsFlags ={
          type: false,
        }
        document.removeEventListener('mouseup', this.closeDd)
      },100)
    },
    sendForm(event) {
      //Блокируем кнопку
      var button = event.currentTarget.classList
      button.add('stopPointer')
      this.$validate()
        .then((success) => {
          if (success) {
            var sendData = new FormData
            sendData.append('type', this.formData.type)
            sendData.append('message', this.formData.message)
            sendData.append('sphere', this.managerData.departmentId)
            this.$axios.$post('/application', sendData).then((response) => {
              button.remove('stopPointer')
              this.$emit('sendSuccess', {
                title: this.$t('MODAL_REQUEST_FORM_SUCCESS_TITLE'),
                text: this.$t('MODAL_REQUEST_FORM_SUCCESS_TEXT'),
              })
            }).catch((error) => {
              button.remove('stopPointer')
              this.$emit('sendSuccess', {title: this.$t('ERROR_TITLE'), text: error.message})
            })
          } else {
            button.remove('stopPointer')
          }
        })
    },
  },
  computed: {
    typeDropDown() {
      return this.$store.state.registrationData.type
    },
  },
  created() {
    this.$store.dispatch('registrationData/getTypes')
  },
}
