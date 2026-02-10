<template>
  <span></span>
</template>

<script>
export default {
  name: "company",
  head(){
    return this.$nuxtI18nSeo()
  },
  created() {
    this.$router.replace(this.localePath({ name: 'company-page', params: { page: 'about-us' }}))
  },
}

</script>
<style></style>
