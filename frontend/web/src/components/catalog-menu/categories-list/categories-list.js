import http from "../../../services/http"
import {cookiesService} from "../../../services/cookies-service"
import _ from "lodash"

export default {
  name: "categories-list",
  data(){
    return {
      locale:'',
    }
  },
  methods: {
    openCatalog(event, id, title) {
      this.$router.push(this.localePath({
        name: 'catalog-categoryName',
        params: { categoryName: this.$urlRusLat(title) + "-" + id }}
      ))
    },
    toggleMenuList(event, cat) {
      event.preventDefault()
      event.stopPropagation()
      const parent = event.target.parentElement.parentElement
      parent.classList.toggle('active')
      if (!cat.children.length) {
        this.$store.dispatch('catalog/getCategoryById', { type: 'categories', ...cat, ignoreResult: true })
      }
    },
    openProduct(event,product, category){
      // const collectionParent = event.target.parentElement.parentElement.getElementsByClassName('active')
      // collectionParent.classList.toggle('active')
      this.$router.push(this.localePath({
        name: 'productName',
        params: { productName: this.$urlRusLat(product.title) + '-' + product.id }}
      ))
    },
    findChildren(arr,id){
      var result = false
      arr.forEach((item)=>{
        if(item.id ===id){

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
      if(category.id && (category.id=== this.$store.state.catalog.currentCategory.id || category.id=== this.$store.state.catalog.currentProduct.id)){
        return true
      }
      if(category.children && category.children.length){
        return this.findChildren(category.children, this.$store.state.catalog.currentCategory.id)
      }
      return false
    },
    sortDepart(departaments) {
      return _.orderBy(departaments, 'title', 'asc')
    },
  },
  mounted() {
    // this.$store.dispatch('catalog/getCategoryById',{id:this.$route.params.category,type:'categories'})
    this.locale = cookiesService.gelLanguage()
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
      return this.$store.state.catalog.currentDepartament.categories
    },
    departaments() {
      return this.$store.state.catalog.departaments
    },
    currentDepartament() {
      return this.$store.state.catalog.currentDepartament
    },
  },
}
