// import {dictionary} from './dictionary'
export default {
  name: "message-modal",
  props:['content'],
  created(){
    //Добавляем слова в глобальный словарь
    // this.$nuxt.$emit('SET-DICTIONARY',dictionary)
  },
  methods:{
    closeModal(){
      this.$emit('closeModal')
    },
  },
}
