<template>
  <div class="feedback-modal-wrp">
    <div class="feedback-modal">
      <div class="title">{{ $t('FOOTER_FEEDBACK_TITLE') }}</div>
      <div class="subtitle">{{$t('FOOTER_FEEDBACK_SUBTITLE')}}</div>
      <div class="form">
        <div class="name">
          <div class="name-title">{{ $t('FEEDBACK_NAME') }}</div>
          <input v-model="formData.name" :class="{'error': validation.hasError('formData.name')}" type="text">
        </div>
        <div class="phone">
          <div class="name-title">{{ $t('FEEDBACK_PHONE') }}</div>
          <input
              type="tel"
              autocomplete="tel"
              v-mask="phoneMask"
              @input="changeMask()"
              placeholder="+7 (999) 999-00-00"
              v-model="formData.phone"
              :class="{'error': validation.hasError('formData.phone')}"
          >
        </div>
        <div class="message">
          <div class="message-title">{{ $t('OPINION_COMPLAINT') }}</div>
          <textarea v-model="formData.message" :class="{'error': validation.hasError('formData.message')}"
                    maxlength="300"></textarea>
        </div>
        <button class="send-button" @click="send($event)">{{ $t('MODAL_SUPPORT_SEND_TITLE') }}</button>
      </div>
      <div v-if="showMessageFlag" class="message-wrapper">
        <div class="message">
          <div class="message-tooltip">
            <p class="text">{{ message.title }}</p>
          </div>
        </div>
      </div>
      <div class="close-button" @click="closeModal()">
        <img alt="close" class="white-close-icon" src="../../../assets/images/close.svg">
        <img alt="close" class="gray-close-icon" src="../../../assets/images/close-gray.svg">
      </div>
    </div>
  </div>
</template>

<script src="./feedback-modal.js"></script>

<style lang="scss" scoped src="./feedback-modal.scss"></style>
