<template>
  <div class="feedback-modal-wrp">
    <div class="feedback-modal">
      <form-feedback :product-name="data"/>
      <div class="close-button" @click="closeModal()">
        <img alt="close" class="white-close-icon" src="../../../assets/images/close.svg">
        <img alt="close" class="gray-close-icon" src="../../../assets/images/close-gray.svg">
      </div>
    </div>
  </div>
</template>

<script src="./feedback-product-modal.js"></script>

<style lang="scss" scoped src="./feedback-product-modal.scss"></style>
