<template>
    <div class="search">
      <page-title :title="titleStr()"/>
      <div class="search-result">
        <div class="search-fall" v-if="!searchResult.items.length">
          <span v-if="lang==='ru'">Продукты по запросу {{searchQuery}} ненайденны</span>
          <span v-if="lang==='en'">No results found for {{searchQuery}}</span>
          <span v-if="lang==='cn'"> {{searchQuery}} -找不到结果</span>
          <span v-if="lang==='tr'">No results found for {{searchQuery}}</span>
        </div>
        <div class="item-result" v-if="searchResult.items.length"  v-for="(product, index) in searchResult.items" :key="index">
          <nuxt-link :to="localePath({name:'productName',params:{productName: $urlRusLat(product.title) + '-' + product.id}})">{{product.title}}</nuxt-link>
          <span>{{product.categories.category.title}}</span>
        </div>
      </div>
      <div class="pagination" v-if="pagination > 1">
        <div class="nav-button left"
             v-if="pagination > 6"
             @click="goPagination(currentOffset - 1)"
             :class="{'disabled': currentOffset === 1}">
        </div>
        <div class="pagination-container" v-if="pagination <= 6">
          <span v-for="offset in pagination" :key="offset" @click="goPagination(offset)" :class="{active:offset === currentOffset}">{{offset}} </span>
        </div>
        <div class="pagination-container" v-if="pagination > 6">
       <span v-for="offset of currentPagination" :key="offset" @click="goPagination(offset)"
             v-if="(currentPagination - offset < 3) && (currentPagination < pagination - 2)"
             :class="{active:offset === currentOffset}" >{{offset}} </span>
          <span>...</span>
          <span v-for="offset of pagination" :key="offset" @click="goPagination(offset)"
                v-if="(offset >= pagination - 2 ) || (currentPagination >= pagination - 2 && (offset >= pagination - 5 ) ) "
                :class="{active:offset === currentOffset}">{{offset}} </span>
        </div>
        <div class="nav-button right"
             v-if="pagination > 6"
             :class="{'disabled': currentOffset === pagination}"
             @click="goPagination(currentOffset + 1)">
        </div>
      </div>
    </div>
</template>

<script src="./search.js">

</script>

<style scoped lang="scss" src="./search.scss">

</style>
