<template>
  <transition name="fade">
    <div class="wrapper-form">
      <div class="item-form-title-form">{{ $t('FEEDBACK_TITLE') }}</div>    
      <div class="form-wrap">        
      <div class="message-wrapper" v-if="showMessageFlag">
          <div class="message">
            <div class="message-tooltip">
              <p class="text">{{message.text}}</p>
            </div>
            <!--a @click="showBlock" id="linkvis" class="linkvis" href="#">Написать ещё...</a-->
          </div>
        </div>
        <div class="form" v-if="showHideForm">
          <div class="item-form" >
            <div class="item-form-title">{{ $t('FEEDBACK_SUBJECT') }}</div>
            <input
              type="text"
              v-model="formData.subject"
              :class="{'error': validation.hasError('formData.subject')}"
            >
          </div>
          <div class="item-form message" >
            <div class="item-form-title">{{ $t('FEEDBACK_MESSAGE') }}</div>
            <textarea
              v-model="formData.message"
              :class="{'error': validation.hasError('formData.message')}"
            />
          </div>  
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
              v-model="formData.company"
              :class="{'error': validation.hasError('formData.company')}"
            >
          </div>
          <div class="item-form" >
            <div class="item-form-title">{{ $t('ACCOUNT_PAGE_PERSONAL_TITLE_CITY') }}</div>
            <input
              type="text"
              v-model="formData.city"
              :class="{'error': validation.hasError('formData.city')}"
            >
          </div>
          <div class="item-form" >
            <div class="item-form-title">{{ $t('FEEDBACK_CLOSEST_OFFICE') }}</div>
            <select v-model="formData.office">
            <option v-for="office in $t('OFFICES', { returnObjects: true })" :key="office">{{ office }}</option>
            </select>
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
          <button @click="sendForm($event)" class="button-send-form">
            {{ $t('MODAL_REQUEST_FORM_BUTTON_SUBMIT') }}</button>
        </div>

      </div>
    </div>
  </transition>
</template>
<script src="./form-feedback.js"></script>
<style src="./form-feedback.scss" lang="scss" scoped></style>
<style src="../registration-form/registration-form.scss" lang="scss" scoped></style>
