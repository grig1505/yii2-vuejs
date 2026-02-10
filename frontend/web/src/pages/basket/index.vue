<template>
  <div class="basket">
      <page-title :title="$t('BASKET_TITLE')"/>
      <div class="basket__content">
        <h2>{{ $t('BASKET_TITLE2') }}</h2>
        <BasketTable v-if="basket.length" :items="basket" @removeItem="removeProductFromBasket"/>
        <h4 v-else>{{ $t('BASKET_EMPTY') }}</h4>
      </div>
  </div>
</template>

<script src="./basket.js" scoped></script>
<style lang="scss" src="./basket.scss" scoped></style>
