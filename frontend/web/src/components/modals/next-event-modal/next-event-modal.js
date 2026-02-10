import http from "../../../services/http"

export default {
  http,
  name: "nextevent",
  data() {
    return {
      show:true,
      showScrollModal:true,
    }
  },
  methods:{
    closeModal(){
      this.$emit('closeModal')
    },
 
  },
}
