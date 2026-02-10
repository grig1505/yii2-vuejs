<template>
    <div class="dropdown" :class="{'open':open && filterdOptions.length}">
     <div class="item-dropwdown" v-if="dataType==='object'" v-for="(option, index) of filterdOptions" :key="index" @click="selectOption({data:option.data, id:option.id})">
      {{option.data}}
    </div>
      <div class="item-dropwdown" v-if="!dataType" v-for="(option, index) of filterdOptions" :key="index" @click="selectOption(option)">
        {{option}}
      </div>
      <div class="item-dropwdown header" v-if="dataType ==='searchPreview'" v-for="(option, index) of filterdOptions" :key="index" @click="selectOption(option.query)">
        {{option.query}} <span>{{option.type}}</span>
      </div>

  </div>
  <!---->
</template>
<script scoped src="./dropdown.js"></script>

<style lang="scss" scoped src="./dropdown.scss"></style>
