<template>
    <div class="news">
      <page-title :title="$t('NEWS_PAGE_TITLE')"/>
      <ul class="news-list">
        <li class="news-item" v-for="(news, index) in newsList" :key="index">
          <nuxt-link :to="localePath({name:'news-newsId',params:{newsId: news.id}})" class="news-title">{{news.title}}</nuxt-link>
          <div class="news-date">{{news.date}}</div>
        </li>
      </ul>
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

<script src="./news.js"></script>

<style scoped lang="scss" src="./news.scss"></style>
