<template>
  <div class="main-category">
      <div class="title">
        <h1 v-html="$t('TITLE_CATALOG2')"></h1>
      </div>
      <div>
 
      <ul class="mct">
      <li v-for="link in sortedDeps" :key="link.id">
      <template v-if="link.under_url">
      <a :href="link.under_url" :style="linkStyle(link)" target="_blank" rel="noopener noreferrer">
      {{ link.title }}
      </a>
      </template>
      <template v-else>
      <nuxt-link :to="localePath({ 
      name: 'catalog-categoryName', 
      params: { categoryName: $urlRusLat(link.title) + '-' + link.id }
      })" 
      :style="linkStyle(link)"
      >
      {{ link.title }}
      </nuxt-link>
      </template>
      </li>

      </ul>
       <!-- Защита от уязвимостей rel="noopener noreferrer" -->
        <!--ul class="mct">
          <a v-for="(link, index) in sortArrays(categories)" :key="index" :href="link.href" :class="'bl_'+link.block_id">
            <li>{{ link.title}}</li>
          </a>
          <a href="https://ets-stroy.ru/" target="_blank" class="bl_50"><li v-html="$t('BULDING_SYSTEMS')"></li></a>
        </ul-->
      </div>
  </div>
</template>

<script scoped src="./main-category.js"></script>
<style lang="scss" scoped src="./main-category.scss"></style>
