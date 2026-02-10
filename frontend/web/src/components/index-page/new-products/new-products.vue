<template>
  <div class="new-products">
    <div class="new-products__header">
      <div class="title">
        <h2>{{ $t('INDEX_NEW_PRODUCTS_TITLE') }}</h2>
      </div>
      <div v-if="products" class="products-list">
        <ul>
          <li v-for="(link,index) in products" :key="index">
            <a :href="link.href">{{ link.title }}</a>
          </li>
        </ul>
      </div>
    </div>
    <nuxt-link :to="localePath('catalog')">
      <div class="to-catalog">
        {{ $t('INDEX_NEW_PRODUCTS_TO_CATALOG') }}
      </div>
    </nuxt-link>
  </div>
</template>

<script scoped src="./new-products.js"></script>
<style lang="scss" scoped src="./new-products.scss"></style>
