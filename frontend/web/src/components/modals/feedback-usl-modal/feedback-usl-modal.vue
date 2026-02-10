<template>
  <div class="feedback-modal-wrp">
    <div class="feedback-modal" v-click-outside="externalClick">
        <transition name="fade">
    <div class="wrapper-form">
      <div class="item-form-title-form" v-if="showHideForm">{{ $t('LINK_USL_TEH_TITLE') }}</div>
      <div class="form-wrap">        
      <div class="message-wrapper" v-if="showMessageFlag">
          <div class="message">
            <div class="message-tooltip">
              <p class="text">{{message.text}}</p>
            </div>
          </div>
        </div>
        <div class="form" v-if="showHideForm"> 
          <div class="item-form" >
            <div class="item-form-title">{{ $t('FEEDBACK_NAME2') }}</div>
            <input
              type="text"
              autocomplete="name"
              v-model="formData.name"
              :class="{'error': validation.hasError('formData.name')}"
            >
          </div>
          <div class="item-form" >
            <div class="item-form-title">{{ $t('FEEDBACK_COMPANY') }}</div>
            <input
              type="text"
              autocomplete="company"
              v-model="formData.company"
              :class="{'error': validation.hasError('formData.company')}"
            >
          </div>
          <div class="item-form" >
            <div class="item-form-title">{{ $t('FEEDBACK_PHONE') }}</div>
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
          <div class="item-form" >
          <div class="item-form-title">{{ $t('FEEDBACK_EMAIL') }}</div>
          <input
            type="email"
            autocomplete="email"
            placeholder="example@gmail.com"
            v-model="formData.email"
            :class="{'error': validation.hasError('formData.email')}"
          >
          </div>
          <div class="item-form message" >
            <div class="item-form-title">{{ $t('FEEDBACK_MESSAGE') }}</div>
            <textarea
              v-model="formData.message"
              :class="{'error': validation.hasError('formData.message')}"
            />
          </div> 
          <button @click="sendForm($event)" class="button-send-form">
            {{ $t('MODAL_REQUEST_FORM_BUTTON_SUBMIT') }}</button>
        </div>

      </div>
    </div>
  </transition>
      <div class="close-button" @click="closeModal()">
        <img alt="close" class="white-close-icon" src="../../../assets/images/close.svg">
        <img alt="close" class="gray-close-icon" src="../../../assets/images/close-gray.svg">
      </div>
    </div>
  </div>
</template>

<script src="./feedback-usl-modal.js"></script>

<style lang="scss" scoped src="./feedback-usl-modal.scss"></style>
