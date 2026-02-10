<template>
    <div class="request-modal" :class="{'hide':hide}">
      <div class="title">{{$t('MODAL_REQUEST_TITLE')}}</div>
        <div class="form" ref="form">
          <div class="item-form">
            <div class="item-form-title"> {{$t('MODAL_REQUEST_FORM_TITLE_THEME')}}</div>
            <div class="select-wrap">
              <div class="select" @click="openDropDown('type')" :class="{'error': validation.hasError('formData.type'), blur:!userWrite.type}">
                {{userWrite.type ? userWrite.type : $t('MODAL_REQUEST_FORM_PLACEHOLDER_THEME') }}
              </div>
              <drop-down
                :open="dropDownsFlags.type"
                :options="typeDropDown"
                :dataType="'object'"
                :filter="''"
                @optionSelected="dropDownSelect('type',$event)"/>
            </div>
          </div>
          <div class="item-form">
            <div class="item-form-title">{{$t('MODAL_REQUEST_FORM_TITLE_MESSAGE')}}</div>
            <textarea maxlength="300" v-model="formData.message"
                      :class="{'error': validation.hasError('formData.message')}"></textarea>
          </div>
          <div class="button-send-form" @click="sendForm($event)">
            {{$t('MODAL_REQUEST_FORM_BUTTON_SUBMIT')}}
          </div>
          <div class="user-agreement">
            Нажимая кнопку «Отправить», вы принимаете условия <br>
            <span @click="openUserAgreement()">Пользовательского соглашения</span>
          </div>
        </div>
        <div class="scroll-cursor" ref="scrollCursor"></div>
      <div class="close-button" @click="closeModal()">
        <img class="white-close-icon" src="../../../assets/images/close.svg" alt="close">
        <img class="gray-close-icon" src="../../../assets/images/close-gray.svg" alt="close">
      </div>
    </div>
</template>

<script src="./application-modal-short.js"></script>
<style scoped src="./application-modal-short.scss" lang="scss"></style>
