<template>
    <product-content/>
</template>
<script>
import productContent from '~/components/product-content/product-content.vue'
import {cookiesService} from '~/services/cookies-service.js'

export default {
  name: "index-product",
  head() {
    return {
      title: this.$store.state.catalog.currentProduct.title,
      meta: [
        {hid: 'description', name: 'description', content: +this.$store.state.catalog.currentProduct.meta_description},
      ],
    }
  },
  scrollToTop: true,
  components:{
    productContent,
  },
  async fetch(context) {
    var lang = cookiesService.gelLanguage()
    if(lang=='ru'){
      const product = await context.store.dispatch('catalog/getProductById', context.params.product)
      await context.redirect(context.store.app.localePath({ name: 'productName', params: { productName: context.store.app.$urlRusLat(product.title) + '-' + context.params.product }}))
    }else {
      await context.redirect(context.store.app.localePath({ name: 'catalog-departament-spheres', params: { departament:  context.params.departament}}))
    }
  },
}
</script>

<style>

</style>