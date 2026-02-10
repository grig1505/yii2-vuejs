import Cookies from 'js-cookie'
import modal from '~/components/modals/modal.vue'
import {cookiesService} from "../../services/cookies-service"
import FormFeedback from '~/components/form-feedback/form-feedback.vue'

import Breadcrumb from '~/components/breadcrumb/breadcrumb.vue'

export default {
  name: "product-content",
  scrollToTop: true,
  components:{
    modal,
    FormFeedback,
    Breadcrumb,

  },
  data() {
    return {
      //idp: this.$store.state.catalog.currentProduct.id,
      modalFlag:false,
      modalType:'',
      modalData:'',
      scrollFormulation: 0,
      sample: 'образец',
      classActiveLeftFlag: false,
      classActiveRightFlag: false,
      //Начальная позиция событий touch
      touchStartPosition: 0,
      interval: '',
      isOpenContacts: false,
    }
  },
  methods: {
    click_add_order() {
      if (this.$metrika) this.$metrika.reachGoal('add_order')
      return true
    },
    click_add_order_sample() {
      if (this.$metrika) this.$metrika.reachGoal('order_sample')
      return true
    },
    openFeedbackModal(type,data,scrollable){
      this.$nuxt.$emit('OPEN-MODAL',{type:type,data:data,scrollable:scrollable})
    },
    openNexteventModal(type,data,scrollable = true){
      this.$nuxt.$emit('OPEN-MODAL',{type:type,data:data,scrollable:scrollable})
    },
    touchHandler(event) {
      //Устанавливаем начальную позицию события touch
      if (event.changedTouches) {
        this.touchStartPosition = Math.floor(event.changedTouches[0].clientX)
      }
    },
    //Скролл перетаскиванием на touch
    touchSroll(event) {
      //  Ограничение скрола
      var limit = this.$refs.formulationWrapper.clientWidth - this.$refs.formulationContainer.scrollWidth
      if (limit < 0) {
        //Определяем расстояние
        var path = (this.touchStartPosition - event.changedTouches[0].clientX)
        if (limit < (this.scrollFormulation - path)) {
          //  Сдвиг контейнера
          this.scrollFormulation -= path
          this.classActiveLeftFlag = true
          this.classActiveRightFlag = true

          if (this.scrollFormulation > 0) {
            this.scrollFormulation = 0
            this.classActiveLeftFlag = false
          }
          //Двигаем контейнер
          this.$refs.formulationContainer.style.left = this.scrollFormulation + 'px'
        } else {
          this.classActiveRightFlag = false

        }
        //Запоминаем позицию касания
        this.touchStartPosition = Math.floor(event.changedTouches[0].clientX)
      }

    },
    scrollContainer(direction) {

      var limit = this.$refs.formulationWrapper.clientWidth - this.$refs.formulationContainer.scrollWidth
      if (limit < 0) {
        if (direction === 'right') {
          if (this.scrollFormulation - 25 > limit) {
            this.scrollFormulation -= 25
            this.classActiveLeftFlag = true
          } else {
            this.scrollFormulation = limit
            this.classActiveRightFlag = false
          }
        }
        if (direction === 'left') {
          if (this.scrollFormulation + 25 < 0) {
            this.scrollFormulation += 25
            this.classActiveRightFlag = true
          } else {
            this.scrollFormulation = 0
            this.classActiveLeftFlag = false
          }
        }
        this.$refs.formulationContainer.style.left = this.scrollFormulation + 'px'
      }
    },
    scrollIntervalStart(direction) {
      if (!this.interval) {
        this.interval = setInterval(() => {
          this.scrollContainer(direction)
        }, 50)
      }
    },
    toutchRight() {
      this.scrollIntervalStart('right')
    },
    toutchLeft() {
      this.scrollIntervalStart('left')
    },
    clearScrollInterval() {
      clearInterval(this.interval)
      this.interval = 0
    },
    openModalFeedback(){
      var params = {
        type:'application',
        data:{
          departmentId:this.$route.params.departament,
        },
      }
      this.$nuxt.$emit('OPEN-MODAL',params)
    },
    addToBasket(type) {
      //type === 'undefined'
      this.openNexteventModal('next-event')
      console.log(type)
      //let k = 
      this.$store.dispatch('basket/addProductToBasket', type === 'образец' ? { ...this.currentProduct, type: type} : this.currentProduct)
      //console.log(k)
    
    },

   
  },
  created() {
    console.log('product-content '+ this.$store.state.catalog.currentProduct.id) 
  //console.log('product-content '+ this.$store.state.catalog.currentProduct)
    /*
    * var lang = cookiesService.gelLanguage()
    * if(lang !== 'ru' && typeof this.localePath !== 'undefined'){
    *   this.$router.replace(this.localePath('catalog'))
    * }
   * Устанавливаем язык на русский
   *  if(this.$i18n.locale !== 'ru'){
    *   this.$router.replace('/catalog/'+this.$route.params.departament + '/' + this.$route.params.category)
   *  }
 * this.$store.dispatch('catalog/getProductById', this.$route.params.product)
 * console.log(this.$i18n.locale+this.$route.params.path)
 * console.log('product-content '+ this.$store.state.catalog.currentProduct.id)
*/
  },
  mounted() {
    if(this.currentProduct.coFormulation && this.currentProduct.coFormulation.length){
      if (process.browser ) {
        window.addEventListener('resize',(event)=>{
          var limit = this.$refs.formulationWrapper.clientWidth - this.$refs.formulationContainer.scrollWidth
          if (limit > 0) {
            this.classActiveRightFlag = false
            this.classActiveLeftFlag = false
            this.scrollFormulation = 0
            this.$refs.formulationContainer.style.left = this.scrollFormulation + 'px'
          }else{
            if(this.scrollFormulation === 0){
              this.classActiveRightFlag = true
              this.classActiveLeftFlag = false
            }else{
              if(this.scrollFormulation <= limit){
                this.classActiveRightFlag = false
                this.classActiveLeftFlag = true
              }else{
                this.classActiveRightFlag = true
                this.classActiveLeftFlag = true
              }
            }
          }
        })
      }
      var limit = this.$refs.formulationWrapper.clientWidth - this.$refs.formulationContainer.scrollWidth
      if (limit < 0) {
        this.classActiveRightFlag = true
      }
    }

  },
  computed: {
    currentProduct() {
      return this.$store.state.catalog.currentProduct
    },
    getToken() {
      if (cookiesService.getCookie()) {
        return true
      }
      return false
    },
    pieces(){
      if (!this.$store.state.catalog.currentProduct) return []
      const prod = this.$store.state.catalog.currentProduct
     // console.log('prod '+prod)
      const product = {
        title: prod.title,
        url: `${this.$i18n.locale === 'ru' ? '' : `/${this.$i18n.locale}`}/${this.$urlRusLat(prod.title)}-${prod.id}`,
      }
      const categories = prod.categories.map(
        ({category}) => ({
          title: category.title,
          url: `${this.$i18n.locale === 'ru' ? '' : `/${this.$i18n.locale}`}/catalog/${this.$urlRusLat(category.title)}-${category.id}`,
        }))
      const depart = {
        title: `${prod.departament.title[0]}${prod.departament.title.toLowerCase().slice(1)}`,
        url: `${this.$i18n.locale === 'ru' ? '' : `/${this.$i18n.locale}`}/catalog/${this.$urlRusLat(prod.departament.title)}-${prod.departament.id}`,
      }
      const catalog = {
        title: this.$t('BREADCRUMBS_CATALOG'),
        url: `${this.$i18n.locale === 'ru' ? '' : `/${this.$i18n.locale}`}/catalog`,
      }

      return [ catalog, depart, ...categories, product ]
    },
    spheresLinks() {
      if (!this.$store.state.catalog.currentProduct) return []
      return this.currentProduct.spheres.map(({sphere, department}) => ({
        id: sphere.id,
        title: sphere.title,
        url: `${this.$i18n.locale === 'ru' ? '' : `/${this.$i18n.locale}`}/catalog/${department.id}/spheres/${sphere.id}`,
      }))
    },
  },
  watch: {
    '$route.params.productName'() {
      // this.$store.dispatch('catalog/getProductById', this.$route.params.product)
      
      //const productId = parseInt(cookiesService.getkey('currentProduct'))
      //this.$store.dispatch('catalog/getProductById', productId)

      if(process.browser) { window.scrollTo(0,0)}
      var lang = cookiesService.gelLanguage()
      if(lang !== 'ru' && typeof this.localePath !== 'undefined' && typeof this.$store.state.catalog.currentDepartament !== 'undefined'){
        this.$router.replace(this.localePath({ name: 'catalog-categoryName', params: { categoryName: this.$urlRusLat(this.$store.state.catalog.currentDepartament.url) + '-' + this.$store.state.catalog.currentDepartament.id}}))
      }
    },
  },
}
