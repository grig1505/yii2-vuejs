<template>

    <div class="departament" :class="this.$urlRusLat(departament.url)" :style="linkStyle(departament.icon)">
      <a 
        v-if="departament.underlink"
        :href="departament.underlink"
        target="_blank"   
        rel="noopener noreferrer" 
        class="title"
        >
        {{departament.title}}
      </a>
      <nuxt-link
      v-else
        :to="localePath({name:'catalog-categoryName',params: { categoryName: this.$urlRusLat(departament.url) + '-' + departament.id}})"
        class="title"
        :style="linkStyle(linkStyle(departament.icon))"
      >{{departament.title}}</nuxt-link>
      <div class="categories">
        <ul>
          <li v-for="(category, index) in departament.categories" :key="index">
            <nuxt-link
              :to="localePath({name:'catalog-categoryName',params: { categoryName: $urlRusLat(category.url) + '-' + category.id}})"
            >{{category.title}}</nuxt-link>
          </li>
        </ul>
      </div>
      <a 
        v-if="departament.underlink"
        :href="departament.underlink"
        target="_blank"   
        rel="noopener noreferrer" 
        class="view-all-catalog-link"
        >
        <div class="view-all">
          {{$t('GO_TO_UNDER_SITE')}}  <span> </span>
        </div>
      </a>  
      <nuxt-link
        v-else
        :to="localePath({name:'catalog-categoryName',params: { categoryName: this.$urlRusLat(departament.url) + '-' + departament.id}})"
        class="view-all-catalog-link"
      >      
        <div class="view-all">
          {{$t('GO_TO_DEPARTAMENT')}}  <span v-if="departament.categories.length != 0">{{departament.categories.length}}</span>
        </div>
      </nuxt-link>
    </div>
</template>

<script scoped src="./departament.js"></script>
<style lang="scss" scoped src="./departament.scss"></style>
