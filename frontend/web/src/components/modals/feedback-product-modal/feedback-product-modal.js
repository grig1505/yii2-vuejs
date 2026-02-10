import FormFeedback from '~/components/form-feedback/form-feedback.vue'

export default {
  name: "feedback-product-modal",
  components:{
    FormFeedback,
  },
  props: {
    data: {
      type: String,
    },
  },
  data() {
    return {
    }
  },
  methods: {
    closeModal() {
      this.$emit('closeModal')
    },
  },
}
