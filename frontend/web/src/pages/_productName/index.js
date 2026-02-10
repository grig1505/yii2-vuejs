import http from '~/services/http'
import productContent from '~/components/product-content/product-content.vue'
import {cookiesService} from '~/services/cookies-service.js'
import CatalogMenu from '~/components/catalog-menu/catalog-menu.vue'
 

export default {
  name: "index-product",
  head() {
    const canonical = `${this.myHostNameDomain}${this.$route.path
      .toLowerCase()
      .replace(/\/$/, '')}`
    return {
      title: this.$store.state.catalog.currentProduct.title,
      meta: [
        {
          hid: 'description',
          name: 'description',
          content: this.$store.state.catalog.currentProduct.meta_description || this.$store.state.catalog.currentProduct.title + '. Купить по выгодной цене. В наличии на складе и под заказ. Узнать стоимость по запросу в ГК ЕТС.',
        },
      ],
      link: [{ rel: 'canonical', href: canonical }],
    }
  },
  scrollToTop: true,
  components: {
    productContent,
    CatalogMenu,
  },
  asyncData({ app, store, redirect, params, $axios }){
    
    const locale = app.i18n.locale
    const categories = store.state.catalog.currentProduct.categories
    if (locale !== 'ru') {
      try {
        const parentCategory = categories[1] ?  categories[1].category : categories[0].category
        const path = `/${locale}/catalog/${app.$urlRusLat(parentCategory.titleEn)}-${parentCategory.id}`
        redirect(path)
      } catch (e) {
        console.error(e)
        redirect(store.app.localePath({ name: 'catalog-departament-categories', params: { departament:  params.departament}}))
      }
    }
  },
  async fetch({ params, store, app, error }) {
    var lang = 'ru'
  // console.log('lang '+ lang)
    if(lang === 'ru'){
      const currentProduct = store.state.catalog.currentProduct
    //  console.log('fetch currentProduct'+ currentProduct)
      let productId = null
      if (typeof params !== 'undefined' && typeof params.productName !== 'undefined') {
        let arrProductName = params.productName.split('-')
        productId = arrProductName[arrProductName.length - 1]
      }
      productId = parseInt(productId)
      if (!currentProduct || currentProduct && currentProduct.id !== productId) {

        const prod = await store.dispatch('catalog/getProductById', productId)
      }
        
    }
    const currentProduct = store.state.catalog.currentProduct
 
    //console.log('mounted!!!!!')
 
    //const t = store.state.catalog
    //console.log('this.$store.state.catalog>', t)
    
    
    //console.log('currentProduct '+currentProduct)
    //console.log('app.i18n.locale '+app.i18n.locale)
    //console.log('params.productName.lastIndexOf('-') '+params.productName.lastIndexOf('-'))
    //console.log('app.$urlRusLat(currentProduct.title) '+app.$urlRusLat(currentProduct.title))

    if((app.i18n.locale != 'cn' || app.i18n.locale != 'tr') && params.productName.substr(0, params.productName.lastIndexOf('-') )!= app.$urlRusLat(currentProduct.title)) {
      return error({
        statusCode: 404,
        message: 'Страница не найдена!',
      })
    }
    // const departamentIdCookie = parseInt(cookiesService.getkey('currentDepartament'))
    // const categoryIdCookie = parseInt(cookiesService.getkey('currentCategory'))
    const departamentIdCookie = parseInt(store.state.catalog.currentDepartament.id)
    const categoryIdCookie = parseInt(store.state.catalog.currentCategory.id)
    let Id = null
    let found = store.state.catalog.currentCategory.categories && store.state.catalog.currentCategory.categories.length == 0
    if (typeof currentProduct === 'object' && typeof currentProduct.categories === 'object') {
      // console.log('departamentIdCookie', departamentIdCookie)
      // console.log('categoryIdCookie', categoryIdCookie)
      // console.log('currentProduct', currentProduct.categories)
      await store.dispatch('catalog/getDepartamentById', departamentIdCookie)
      const categories = currentProduct.categories.filter((item)=> {
        return (typeof item === 'object')})
      await Promise.all(categories.map((item) => new Promise(async(resolve, reject)=>{
        const selectedCategory = await store.dispatch('catalog/getCategoryById', { id: item.category.id, type: 'categories', ignoreResult: true })
        if (!selectedCategory.categories.length) {
          reject(item.category.id)
        } else {
          resolve(item)
        }
      })))
        .then((result) => { console.log(result) })
        .catch(async(id) => {
          Id = id
        })
      await store.dispatch('catalog/getCategoryById', { id: Id, type: 'categories' })
      /*for (const i in currentProduct.categories) {
        const currentCategory = currentProduct.categories[i]
        if (
          typeof currentCategory === 'object'
          && typeof currentCategory.department === 'object'
          && typeof currentCategory.department.id !== 'undefined'
          && currentCategory.department.id === departamentIdCookie
        ) {
          let result = await store.dispatch('catalog/getDepartamentById', currentCategory.department.id)
          if(!found) {
            await store.dispatch('catalog/getCategoryById', { id: currentCategory.category.id, type: 'categories' })
            let selectedCategory = store.state.catalog.currentCategory
            found |= !selectedCategory.categories.length
          }
          // console.log('original_id', this.$store.state.catalog.departaments, this.$store.state.catalog, currentCategory)

        }
      }*/
    }
  },
  computed: {
    myHostNameDomain() {
      return this.$config.myHostNameDomain;
    }
  }

}

