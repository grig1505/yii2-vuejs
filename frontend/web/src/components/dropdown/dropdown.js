export default {
  name: "dropdown",
  props: ['open', 'options', 'filter', 'dataType'],
  data() {
    return {
      type: '',
    }
  },
  methods: {
    style(flag) {
      if (flag) {
        return '180px'
      } else {
        return '0'
      }
    },
    selectOption(value) {
      this.$emit('optionSelected', value)
    },
  },
  computed: {
    filterdOptions() {
      if(this.dataType === 'object'){
        return this.options.filter((option)=>{
          return option.data.toLowerCase().indexOf(this.filter.toLowerCase())!== -1
        })
      }
      if(!this.dataType){
        return this.options.filter((option)=>{
          return option.toLowerCase().indexOf(this.filter.toLowerCase())!== -1
        })
      }
      if(this.dataType === 'searchPreview'){
        return this.options
      }

    },
  },
}
