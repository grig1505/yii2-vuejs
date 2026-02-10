import { mapState } from 'vuex'
import VSlider from '~/components/v-slider/v-slider.vue'
import _ from "lodash"

export default {
  name: "news-block",
  data(){
    return{
      options: {
        items: 4,
        margin: 20,
        nav: true,
        dots: true,
        loop: true,
        timing: 'cubic-bezier(0, 0.72, 0.64, 1.06)',
        offset: 1,
        prevNav: ' ',
        nextNav: ' ',
        sibling: true,
        responsive : {
          320:{
            items:1,
          },
          550:{
            items:2,
          },
          768:{
            items:2,
          },
          800:{
            items:2,
          },
          1000:{
            items:3,
          },
          1025:{
            items:3,
          },
          1300:{
            items:4,
          },
        },
      },
    }
  },
  components: {
    'vslider': VSlider,
  },
  created(){
    this.$store.dispatch('news/getNewsList',{offset:0,limit:10})
 
  },
  watch: {
    '$i18n.locale'(to, from) {
      this.$store.dispatch('news/getNewsList',{offset:0,limit:10})
    },

  },
  computed: {
    //...mapState('news', ['list']),
    slides(){
      //console.log('title '+ this.list)
      return this.$store.state.news.list
    },
  },

}
