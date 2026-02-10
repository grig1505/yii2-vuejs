<template>
  <div>
<h2><a target="_blank" v-on:mouseover="mouseover" v-on:mouseleave="mouseleave" href="https://hh.ru/employer/3015440?hhtmFrom=vacancy">Актуальные вакансии</a></h2>  
<progressbar/>  
<div v-for="(make, index) in Object.keys(groups)" :key="index">
  <p><strong>{{ make }}</strong></p>
  <div class="str" v-for="(model, innerIndex) in groups[make]" :key="innerIndex">
    <div>
      <a target="_blank" v-on:mouseover="mouseover" v-on:mouseleave="mouseleave" :href="'https://hh.ru/vacancy/'+model.id">{{model.name}}</a>
    </div>
  </div>
</div>
  </div>
</template>
 
<script src="./hhru.js"></script>
<style scoped lang="scss" src="./hhru.scss"></style>
