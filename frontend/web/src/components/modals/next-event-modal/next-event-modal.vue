<template>
    <div class="nextevent">
      <div class="forms-text">
        <div class="title">
          Ваш товар добавлен в корзину
        </div>
           <div @click="closeModal()" class="nextevent-link"><nuxt-link to="/basket">Перейти в корзину</nuxt-link></div>
           <div @click="closeModal()" class="nextevent-link">Продолжить работу в каталоге</div>
      </div>
      <div class="close-button" @click="closeModal()">
       <img class="white-close-icon" src="../../../assets/images/close.svg" alt="close">
        <img class="gray-close-icon" src="../../../assets/images/close-gray.svg" alt="close">
      </div>
    </div>
</template>
<script src="./next-event-modal.js"></script>
<style scoped src="./next-event-modal.scss" lang="scss"></style>
