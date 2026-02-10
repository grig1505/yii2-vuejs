import VSlider from '~/components/v-slider/v-slider.vue'

export default {
  name: "info-block",
  props:['color', 'size', 'content'],
  data(){
    return{
      options: {
        items: 2,
        margin: 20,
        nav: false,
        dots: true,
        loop: false,
        timing: 'cubic-bezier(0, 0.72, 0.64, 1.06)',
        offset: 1,
        prevNav: ' ',
        nextNav: ' ',
        sibling: false,
        responsive : {
          315:{
            items:1,
          },
          640:{
            items:2,
          },
          990:{
            items:2,
          },
          1000:{
            items:2,
          },
        },
      },
    }
  },
  components: {
    'vslider': VSlider,
  },
}
