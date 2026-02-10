import http from '../../../services/http'
export default {
  http,
  name: "map-block",
  data(){
    return{
      isActive: false,
    }
  },
  props: ['perenos'],
  components: {
  },
  methods: {
    //mActive: function(e){
    //this.isActive = (this.isActive != e.target) ? e.target : false
    //console.log('isActive '+ this.isActive)
    // console.log('e '+ e.target)
    //},
    linkpoint: function(e){
      const text =  this.$el.getElementsByTagName('text')
      const path =  this.$el.getElementsByTagName('path')

/*       text.forEach(function(item, i) {
        item.style.display = "none"
      })
      path.forEach(function(item, i) {
        item.classList.remove("path")
      }) */
      for (let i = 0; i < text.length; i++) {
        text[i].style.display = "none"
      }
      for (let i = 0; i < path.length; i++) {
        path[i].classList.remove("path")
      }
      
      if(e.target.tagName == 'polygon'){
        e.target.parentNode.childNodes[2].classList.add("path")
      }
      if(e.target.tagName == 'path'){
        e.target.classList.add("path")
      }
      e.target.parentNode.lastChild.style.display = "block"
      
    },
    nopoint: function(e){
      const text =  this.$el.getElementsByTagName('text')
      const path =  this.$el.getElementsByTagName('path')

/*       text.forEach(function(item, i) {
        item.style.display = "none"
      })
      path.forEach(function(item, i) {
        item.classList.remove("path")
      }) */
      for (let i = 0; i < text.length; i++) {
        text[i].style.display = "none"
      }
      for (let i = 0; i < path.length; i++) {
        path[i].classList.remove("path")
      }
      //console.log(e.target)
    },
    


  },

}
