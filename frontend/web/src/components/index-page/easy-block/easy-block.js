import _ from "lodash"

export default {
  name: "easy-block",
  props:['position','perenos', 'color', 'size', 'content', 'content2'],

  computed: {
 
  },
  created(){
 
  },
  methods:{
    mouseover: function(){
      event.target.style.color = '#FECC00'      
    },    
    mouseleave: function(){
      event.target.style.color = '#fff'
    },
  },
}


