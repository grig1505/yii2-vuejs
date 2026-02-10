export default {
  name: "map-modal",
  props:["data"],
  data(){
    return {
      loader: true,
    }
  },
  methods:{
    closeModal(){
      this.$emit('closeModal')
    },
    hideLoader(){
      this.loader = false
    },
  },
}
