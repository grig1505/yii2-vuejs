<template>
  <div class="wrapper">
    <main-block :categories="content.categories"/>
    <div class="flex-container--custom">
    <main-category :categories="content.categories"/>
    </div>
    <div class="flex-container--custom">
     
     <div :style="{ backgroundImage: `url(${require('@/assets/images/i/sklad.png')})` }" class="photo-banner"></div> 
    <easy-block position="blright" :content="content.individual[4]"/>
    </div>
    <map-block perenos="pr"/>
    <div class="flex-container--custom">
    <info-block :content="content.individual[2]"/>
    </div>
    <div class="flex-container--custom">
    <div :style="{ backgroundImage: `url(${require('@/assets/images/i/people-holding.png')})` }" class="photo-banner"></div>
    <easy-block position="blright" perenos="pr" :content="content.individual[3]"/>
    </div>
    <div class="main-page-inner--blue">
      <div class="flex-container--custom">
        <easy-block position="blleft" perenos="pr"  
        :content="content.individual[5]" 
          color="gray"/>
        <div :style="{ backgroundImage: `url(${require('@/assets/images/i/expsystem.png')})` }" class="photo-banner">
        </div>
      </div>
    </div>
    <div class="main-page-inner--lightblue">
      <div class="flex-container--custom">
        <div :style="{ backgroundImage: `url(${require('@/assets/images/i/1_markina.jpg')})` }" class="photo-banner"></div>
        <easy-block position="blright" :content="content.individual[1]"/>
      </div>
    </div>
    <div class="flex-container--custom">
      <news-block/>
    </div>
    <div class="flex-container-custom">
     <form-main-feedback :product-name="''"/>
    </div>
  </div>
</template>

<script src="./index.js"></script>

<style lang="scss" scoped src="./index.scss"></style>
