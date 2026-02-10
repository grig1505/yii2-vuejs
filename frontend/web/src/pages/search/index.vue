<template>
  <div class="search">
    <div class="search-title">{{$t('SEARCH_RESULT_TITLE')}} {{searchQuery}}</div>
    <div class="tabs-container">
      <div
        class="tab-button"
        :class="{active:tab==='product'}"
        @click="selectTab('product')"
      >{{$t('SEARCH_TAB_PRODUCT')}} {{searchResult.products.length}}</div>
      <div
        class="tab-button"
        :class="{active:tab==='category'}"
        @click="selectTab('category')"
      >{{$t('SEARCH_TAB_CATEGORY')}} {{searchResult.categories.length}}</div>
      <div
        class="tab-button"
        :class="{active:tab==='sphere'}"
        @click="selectTab('sphere')"
      >{{$t('SEARCH_TAB_SPHERE')}}{{searchResult.spheres.length}}</div>
    </div>
    <div class="search-result">
      <div class="container">
        <div class="search-result-group" :class="{active:tab==='product'}">
          <div class="title">
            {{$t('SEARCH_TAB_PRODUCT')}}
            <span>{{searchResult.products.length}}</span>
          </div>
          <div class="item-result" v-for="product in searchResult.products" :key="product.id">
            <nuxt-link
              :to="localePath({name:'productName',params:{productName:$urlRusLat(product.title) + '-' + product.id}})"
              class="name"
            >{{product.title}}</nuxt-link>
            <div class="sphere">{{product.categories.category.title}}</div>
            <div class="category">{{product.categories.department.title}}</div>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="search-result-group" :class="{active:tab==='category'}">
          <div class="title">
            {{$t('SEARCH_TAB_CATEGORY')}}
            <span>{{searchResult.categories.length}}</span>
          </div>
          <div class="item-result" v-for="category in searchResult.categories" :key="category.id">
            <nuxt-link
              :to="localePath({name:'catalog-categoryName',params:{categoryName: $urlRusLat(category.title) + '-' + category.id }})"
              class="name"
            >{{category.title}}</nuxt-link>
          </div>
        </div>
        <div class="search-result-group" :class="{active:tab==='sphere'}">
          <div class="title">
            {{$t('SEARCH_TAB_SPHERE')}}
            <span>{{searchResult.spheres.length}}</span>
          </div>
          <div class="item-result" v-for="sphere in searchResult.spheres" :key="sphere.id">
            <nuxt-link
              :to="localePath({name:'catalog-departament-spheres-category',params:{departament:sphere.department_id ?sphere.department_id:'' ,category:sphere.id}})"
              class="name"
            >{{sphere.title}}</nuxt-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script src="./search.js">
</script>

<style scoped lang="scss" src="./search.scss">
</style>