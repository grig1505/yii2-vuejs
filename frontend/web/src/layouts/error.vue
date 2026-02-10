<template>
  <div class="error-page">
    <h1>{{ (typeof error !== 'undefined' && typeof error.statusCode !== 'undefined') ? error.statusCode : 400 }}</h1>
    <h3 v-html="$t('ERROR_PAGE_TEXT')"></h3>
  </div>
</template>

<script>


export default {
  props: ['error'],
  name : 'error-page',
  head() {
    return this.$nuxtI18nSeo()
  },
}
</script>
<style scoped lang="scss">
  .error-page{
    width: 100%;
    height: 100%;
    background: {
      size: cover;
      repeat: no-repeat;
      image: url("../assets/images/error_bg.jpg");
      position: left;
    };
    padding-left: 190px;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    flex-direction: column;
    color: white;
    @media screen and (max-width: 900px){
      padding-left: 40px;
      justify-content: flex-start;

    }
    h1{
      font-size: 100px;
      font-weight: bold;
      color: white;
      margin-bottom: 40px;
      margin-top: 0;
      @media screen and (max-width: 900px){
        padding-top: 120px;
        font-size: 56px;
      }
    }
    h3{
      font-size: 24px;
      margin: 0;
      @media screen and (max-width: 900px){
        font-size: 16px;
      }

    }
  }
</style>

