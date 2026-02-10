<template>
    <div class="breadcrumb" v-if="!isSphere">
        <div v-for="(item,index) in pieces" :key="index">
            <nuxt-link :to="item.url" class="breadcrumb__link">
                {{item.title}}
                <span style="padding-left:3px; padding-right:3px" v-if="index !== pieces.length-1"> / </span>
            </nuxt-link>
        </div>
    </div>
</template>

<script>
export default {
  name:'Breadcrumb',
  props:{
    pieces:{
      type: Array,
      required: true,
    },
  },
  computed:{
    isSphere(){
      return this.$route.path.includes('sphere')
    },
  },
}
</script>

<style scoped>
  .breadcrumb{
    display:flex;
    position: absolute;
    font-size:13px;
    top:25px;
    flex-wrap: wrap;
  }
  .breadcrumb__link {
    
    color: #0f3c60;
    font-size: 13px;
    font-weight: 500;
    text-transform: initial;
     
  }
  @media screen and (max-width: 1250px) {
    .breadcrumb{
      display: none;
    }
  }
</style>
