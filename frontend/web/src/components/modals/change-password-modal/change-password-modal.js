import SimpleVueValidation from 'simple-vue-validator'
import http from "../../../services/http"
// import {dictionary} from './dictionary'
import {validationReg} from "../../../conts/validators"
import MessageModal from "../../../components/modals/message-modal/message-modal.vue"

const Validator = SimpleVueValidation.Validator

export default {
  name: "change-password-modal",
  components: {
    MessageModal,
  },
  data() {
    return {
      showError: false,
      errorMessage: {
        title: '',
        text: '',
      },
      formData: {
        oldPassword: '',
        newPassword: '',
        newPasswordAgain: '',
      },
    }
  },

  methods: {
    closeModal() {
      this.$emit('closeModal')
    },
    closeError() {
      this.showError = false
      this.errorMessage = {
        title: '',
        text: '',
      }
    },
    save(event) {
      this.$validate()
        .then((success) => {
          if (success) {
            var sendData = new FormData
            sendData.append('oldPassword', this.formData.oldPassword)
            sendData.append('newPassword', this.formData.newPassword)
            this.$axios.$post('/user/password', sendData).then((r) => {
              this.$emit('sendSuccess', {title: 'Изменить пароль', text: 'Пароль успешно изменен'})
            }).catch((error) => {
              this.showError = true
              this.errorMessage = {
                title: this.$t('MODAL_CHANGE_PASSWORD_ERROR'),
                text: error.message,
              }
            })
          } else {
            if (this.validation.errors.length) {
              var text = ''
              //Формируем тело подсказки
              for (var key in this.validation.errors) {
                text += '<p>' + this.validation.errors[key].message + '</p>'
              }
              this.showError = true
              this.errorMessage = {
                title: this.$t('MODAL_CHANGE_PASSWORD_ERROR'),
                text: text,
              }
            }

          }
        })
    },
  },
  validators: {
    "formData.oldPassword": function(value) {
      return Validator.value(value).required(this.$t('MODAL_CHANGE_PASSWORD_OLD_FORM_ERROR_PASSWORD_REQUIRED'))
    },
    "formData.newPassword": function(value) {
      return Validator.value(value)
        .required(this.$t('MODAL_CHANGE_PASSWORD_FORM_ERROR_PASSWORD_REQUIRED'))
        .lengthBetween(6, 60, this.$t('MODAL_CHANGE_PASSWORD_FORM_ERROR_PASSWORD_REGEX'))
    },
    "formData.newPasswordAgain": function(value) {
      return Validator.value(value).required(this.$t('MODAL_CHANGE_PASSWORD_FORM_ERROR_PASSWORD_AGAIN_REQUIRED')).custom(() => {
        if (this.formData.newPassword !== this.formData.newPasswordAgain) {
          return this.$t('MODAL_CHANGE_PASSWORD_FORM_ERROR_PASSWORD_AGAIN_DUPLICATE')
        }
      })
    },

  },
}
