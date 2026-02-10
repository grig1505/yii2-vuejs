import productContent from '~/components/product-content/product-content.vue'
import {cookiesService} from '~/services/cookies-service.js'

export default {
  name: "index-product",
  head() {
    return {
      title: this.$store.state.catalog.currentProduct.title,
      meta: [
        {hid: 'description', name: 'description', content: this.$store.state.catalog.currentProduct.title + '. Купить по выгодной цене. В наличии на складе и под заказ. Узнать стоимость по запросу в ГК ЕТС.'},
      ],
    }
  },
  async fetch(context) {
    var lang = cookiesService.gelLanguage()
    if(lang=='ru'){
      await context.store.dispatch('catalog/getProductById', context.params.product)
      context.redirect(301, '/'+context.app.$urlRusLat(context.store.state.catalog.currentProduct.title) + "-" + context.route.params.product)
    }else {
      await context.redirect('/'+context.store.app.localePath({ name: 'catalog-departament-categories', params: { departament:  context.params.departament}}))
    }
  },
  mounted() {
    // console.log('this.$store.state.catalog', this.$store.state.catalog.currentProduct.title)
    // console.log('urlRusLat', this.$urlRusLat(this.$store.state.catalog.currentProduct.title))
    this.$router.push(this.localePath({
      name: 'productName',
      params: {
        'productName': this.$urlRusLat(this.$store.state.catalog.currentProduct.title) + "-" + this.$route.params.product,
      },
    }))
    // console.log('this.$store.state.catalog.currentProduct _product/index', this.$store.state.catalog)
    // console.log('this.$route.params _product/index', this.$route.params)
  },
  scrollToTop: true,
  components: {
    productContent,
  },

}
