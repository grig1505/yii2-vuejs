<template>
    <div class="message-modal">
      <div class="close-button" @click="closeModal()">
        <img class="white-close-icon" src="../../../assets/images/close.svg" alt="close">
        <img class="gray-close-icon" src="../../../assets/images/close-gray.svg" alt="close">
      </div>
      <div class="title">
          {{content.title}}
      </div>
        <div class="text" v-html="content.text">
        </div>
      <div class="button-close" @click="closeModal()">
          {{$t('MODAL_MESSAGE_UNDERSTAND')}}
      </div>
    </div>
</template>

<script src="./message-modal.js"></script>

<style src="./message-modal.scss" lang="scss" scoped></style>
