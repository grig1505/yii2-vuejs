<template>
  <category-content :category="$store.state.catalog.currentDepartament"/>
</template>

<script>
import CategoryContent from '~/components/category-content/category-content.vue'

export default {
  name: "index-departament",
  head() {
    return {
      title: this.$store.state.catalog.currentDepartament.title,
      meta: [
        {
          hid: 'description',
          name: 'description',
          content: +this.$store.state.catalog.currentDepartament.meta_description,
        },
      ],
    }
  },
  components: {
    CategoryContent,
  },

  // created() {
  //   // if(this.$route.params.departament){
  //   //   this.$store.dispatch('catalog/getDepartamentById',this.$route.params.departament)
  //   // }
  // },
  async fetch({store, params}) {
    await store.dispatch('catalog/getDepartamentById', params.departament)
  },
  watch: {
    '$route.params.departament'() {
      if (this.$route.params.departament) this.$store.dispatch('catalog/getDepartamentById', this.$route.params.departament)
      // обрабатываем изменение параметров маршрута...
    },
  },

}
</script>

<style scoped>

</style>
