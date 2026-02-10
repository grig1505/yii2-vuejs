<template>
  <div class="news-block">
    <div class="news-block__header">
      <div class="ftitle">
        {{ $t('INDEX_NEWS_BLOCK_TITLE') }}
      </div>
      <vslider v-if="slides!=''" v-bind="options">
           <nuxt-link v-for="(news, index) in slides" :key="index" :to="localePath({name:'news-newsId', params:{newsId:news.id}})">
         <div class="item"> 
              <div class="stitle">{{ news.title }}</div>
              <div class="date">{{ news.date }}</div>       
         </div>        
        </nuxt-link>
      </vslider>
    </div>
    <div>

    </div>
    <!--div class="all-news">
      <nuxt-link :to="localePath('news')">{{ $t('INDEX_INFO_BLOCK_MORE') }}</nuxt-link>
    </div-->
  </div>
</template>

<script scoped src="./news-block.js"></script>
<style lang="scss" src="./news-block.scss"></style>
