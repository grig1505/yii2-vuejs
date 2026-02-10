import http from "../../../services/http"
import {cookiesService} from "../../../services/cookies-service"

export default {
  name: "spheres-list",
  data(){
    return{
      locale:'',
    }
  },
  methods: {
    toogleCatalog(event, id) {
      //Проверяем необходимость перехода или просто закрытие меню
      if (!event.target.parentElement.classList.contains('active')) {
        this.$router.push(this.localePath({ name: 'catalog-departament-spheres-category', params: { departament: this.$route.params.departament,category: id}}))
        var collectionParent = event.target.parentElement.parentElement.getElementsByClassName('active')
        while (collectionParent.length) collectionParent[0].classList.remove('active')
        event.target.parentElement.classList.add('active')
      } else {
        var collection = event.target.parentElement.getElementsByClassName('active')
        while (collection.length) collection[0].classList.remove('active')
        event.target.parentElement.classList.remove('active')
      }
    },
    openProduct(event,product){
      var collectionParent = event.target.parentElement.parentElement.getElementsByClassName('active')
      while (collectionParent.length) collectionParent[0].classList.remove('active')
      event.target.parentElement.classList.add('active')
      this.$router.push(this.localePath({ name: 'catalog-departament-spheres-category-product', params: { departament: this.$route.params.departament,category: this.$route.params.category, product:product.id}}))
    },
    //Раскрытие меню при переходе
    findChildren(arr,id){
      var result = false
      arr.forEach((item)=>{
        if(item.id ==id){

          result = true
        }
        if(!result && item.children){
          result = this.findChildren(item.children, id)
        }
      })
      return result
    },
    //Раскрытие меню при переходе
    addClassActive(category) {
      if(category.id && (category.id== this.$route.params.category || category.id== this.$route.params.product)){
        return true
      }
      if(category.children && category.children.length){
        return this.findChildren(category.children, this.$route.params.category)
      }
      return false
    },
  },
  computed:{
    productsList:{
      get(){
        return this.$store.state.catalog.productsList
      },
    },
    currentCategory:{
      get(){
        return this.$store.state.catalog.currentCategory
      },
    },
    currentProduct:{
      get(){
        return this.$store.state.catalog.currentProduct
      },
    },
    categories(){
      return this.$store.state.catalog.currentDepartament.spheres
    },
  },
  mounted() {
    // this.$store.dispatch('catalog/getCategoryById',{id:this.$route.params.category,type:'spheres'})
    this.locale = cookiesService.gelLanguage()
  },
}
