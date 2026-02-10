<template>
<div class="allmenu"> 
<client-only>  
<ul>
<li>
<div class="list-open" @click="toggle($event)" ref="list1">
{{$t('HEADER_LINK_CATALOG2')}} 
</div>
<div class="down" :class="{'up':isActive === $refs.list1}"></div>
      <ul class="list" :class="{'active':isActive === $refs.list1}">
        <li v-for="departamentItem in sortArrays(departaments)" :key="departamentItem.id">
          <a :href="departamentItem.href">
          {{departamentItem.title}}
        </a>
        </li>
      </ul>
</li>
<li><nuxt-link :to="this.localePath({ name: 'company-page', params: { page: 'technical-center' }})"><span> {{$t('HEADER_LINK_USL_TEH')}}</span></nuxt-link></li>
<li v-if="$i18n.locale === 'ru'" ><nuxt-link :to="localePath({ name: 'all-products-letter', params: { letter: 'all' } })"><span>{{$t('HEADER_LINK_ALL_PRODUCTS')}}</span></nuxt-link></li>
<li><nuxt-link :to="localePath('/news')"><span>{{$t('HEADER_LINK_NEWS')}}</span></nuxt-link></li>
          
<li><div class="list-open" @click="toggle($event)" ref="list2">{{$t('HEADER_LINK_COMPANY')}}</div>       
<div class="down" :class="{'up': isActive === $refs.list2}"></div>
<ul class="list" :class="{'active' : isActive === $refs.list2}">
<li v-for="(link, index) in linkList" :key="index">
          <nuxt-link  :to="localePath({name:'company-page',params:{page:link.id}})" ><span>{{link.title}}</span></nuxt-link>
</li>
</ul>
</li>


<li><nuxt-link :to="localePath('/contacts')">
          <span>{{$t('HEADER_LINK_CONTACTS')}}</span></nuxt-link></li>
</ul>          
    </client-only>
   </div>     
</template>
<script src="./allmenu.js"></script>
<style scoped src="./allmenu.scss" lang="scss"></style>
