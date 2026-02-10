import _ from "lodash"

export default {
  name: "button-link",
  props:['typeform','stylecolor'],

  computed: {
 
  },
  created(){
 
  },
  methods:{
    openModal(type,data,scrollable){
      this.$nuxt.$emit('OPEN-MODAL',{type:type,data:data,scrollable:scrollable})
    },
 
  },
}


