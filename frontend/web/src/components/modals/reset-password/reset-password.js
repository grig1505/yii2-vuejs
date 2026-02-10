import http from "../../../services/http"

export default {
  name: "reset-password",
  props: ['hide'],
  components: {},
  data() {
    return {
      email: '',
    }
  },
  methods: {
    closeModal() {
      this.$emit('closeModal')
    },
    sendForm(event) {
      //Блокируем кнопку
      if(this.email){
        var button = event.currentTarget.classList
        button.add('stopPointer')
        var params = {email:this.email}
        http.get('/user/change-password', {params}).then((response) => {
          this.$emit('sendSuccess', {title: this.$t('PASSWORD_RESET_TITLE'), text: this.$t('PASSWORD_RESET_MESSAGE')})
          button.remove('stopPointer')
        }).catch((error) => {
          this.$emit('sendSuccess', {title: this.$t('PASSWORD_RESET_TITLE'), text: this.$t('PASSWORD_RESET_MESSAGE')})
          button.remove('stopPointer')
        })
      }


    },
  },
}
