<template>
    <div class="support-modal">
        <div class="title">{{$t('MODAL_SUPPORT_TITLE')}}</div>
         <div class="subtitle">{{$t('MODAL_SUPPORT_SUBTITLE')}}</div>
      <div class="form">
        <div class="email">
          <div class="email-title">E-MAIL</div>
          <input type="text" v-model="formData.email"  :class="{'error': validation.hasError('formData.email')}">
        </div>
        <div class="message">
          <div class="message-title">{{$t('MODAL_SUPPORT_INPUT_MESSAGE_TITLE')}}</div>
          <textarea maxlength="300" v-model="formData.message"  :class="{'error': validation.hasError('formData.message')}"></textarea>
        </div>
        <button class="send-button" @click="send($event)">{{$t('MODAL_SUPPORT_SEND_TITLE')}}</button>
      </div>
      <div class="close-button" @click="closeModal()">
       <img class="white-close-icon" src="../../../assets/images/close.svg" alt="close">
        <img class="gray-close-icon" src="../../../assets/images/close-gray.svg" alt="close">
      </div>
    </div>

</template>

<script src="./support-modal.js"></script>

<style scoped src="./support-modal.scss" lang="scss"></style>
