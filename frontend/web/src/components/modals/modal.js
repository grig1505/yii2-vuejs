import SupportModal from '~/components/modals/support-modal/support-modal.vue'
import MessageModal from '~/components/modals/message-modal/message-modal.vue'
import ApplicationModalShort from '~/components/modals/application-modal-short/application-modal-short.vue'
import ApplicationModal from '~/components/modals/application-modal/application-modal.vue'
import AgreementModal from '~/components/modals/agreement-modal/agreement-modal.vue'
import TermsAndConditions from '~/components/modals/terms-and-conditions/terms-and-conditions.vue'
import MapModal from '~/components/modals/map-modal/map-modal.vue'
import PasswordModal from '~/components/modals/change-password-modal/change-password-modal.vue'
import ResetPassword from '~/components/modals/reset-password/reset-password.vue'
import FeedbackModal from '~/components/modals/feedback-modal/feedback-modal.vue'
import FeedbackProductModal from '~/components/modals/feedback-product-modal/feedback-product-modal.vue'
import FeedbackUslModal from '~/components/modals/feedback-usl-modal/feedback-usl-modal.vue'
import NextEventModal from '~/components/modals/next-event-modal/next-event-modal.vue'
import {cookiesService} from "../../services/cookies-service"
 

export default {
  name: "modal",
  props: [],
  components: {
    SupportModal,
    MessageModal,
    ApplicationModal,
    ApplicationModalShort,
    AgreementModal,
    MapModal,
    PasswordModal,
    TermsAndConditions,
    ResetPassword,
    FeedbackModal,
    FeedbackProductModal,
    FeedbackUslModal,
    NextEventModal,
 
  },
  data() {
    return {
      userAgreement:false,
      modalType: null,
      modalScrollable: null,
      show:false,
      showScrollModal:false,
      modalData:null,
      cookie:null,
      messageContent: {
        title: '',
        text: '',
      },
    }
  },
 
  methods: {
    closeModal() {
      this.show = false
      this.modalType = null
      this.modalData = null
      this.messageContent = null
      this.$nuxt.$emit('CLOSE-MODAL')

    },
    showMessageModal(data) {
      this.modalType = 'message'
      this.messageContent = data
    },
    openUserAgreement(){
      this.userAgreement = true
    },
    closeUserAgreement(){
      this.userAgreement = false
      if (this.modalType === 'agreement'){
        this.closeModal()
      }
    },

  },
  created(){
    this.$nuxt.$on('OPEN-MODAL', (data) => {
      this.cookie = cookiesService.getCookie()
      this.show = true
      this.showScrollModal = data.scrollable
      this.modalType = data.type
      this.modalData = data.data
      this.messageContent = data.message
      var body = document.getElementsByTagName('body')
      body[0].classList.add('hidden')
    })
  },
  destroyed(){
    var body = document.getElementsByTagName('body')
    body[0].classList.remove('hidden')
  },
  watch: {
    'show'() {
      if (this.show) {
        if (process.browser) {
          var body = document.getElementsByTagName('body')
          body[0].classList.add('hidden')
        }
      } else {
        if (process.browser) {
          var body = document.getElementsByTagName('body')
           body[0].classList.remove('hidden')
        }

      }
    },
  },
}
