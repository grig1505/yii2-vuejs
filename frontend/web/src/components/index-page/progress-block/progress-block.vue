<template>
  <div class="progress-block">
    <div class="images">

      <!--a href="https://site.com/news/94" >
        <img src="../../../assets/images/ICIS.svg" alt="icis logo" />
      </a-->
      <a href="/pdf/ААА.pdf" rel="download">
        <img src="../../../assets/images/AAA.svg" alt="aaa logo" />
      </a>
      <a href="/pdf/IQNet.pdf" rel="download">
        <img src="../../../assets/images/ICO.svg" alt="iso logo" />
      </a>
      <nuxt-link v-if="$i18n.locale === 'ru' || $i18n.locale === 'en' || $i18n.locale === 'cn' || $i18n.locale === 'tr'" :to="localePath('/company/responsible-care')">
       <img src="../../../assets/images/RESP_CARE.svg" alt="responsible care logo" />
      </nuxt-link>
    </div>
  </div>
</template>

<script src="./progress-block.js" scoped></script>

<style lang="scss" src="./progress-block.scss" scoped></style>
