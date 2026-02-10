<template>
  <div class="request-modal" :class="{'hide':hide}">

    <div class="title">{{$t('MODAL_REQUEST_TITLE')}}</div>
    <div class="subtitle">{{$t('MODAL_REQUEST_SUBTITLE')}} <span @click="login()">{{$t('MODAL_REQUEST_LINK')}}</span>
    </div>

    <div class="form-wrap">
      <div class="form">
        <scroll-container>
          <div class="item-form">
            <div class="item-form-title"> {{$t('MODAL_REQUEST_FORM_TITLE_THEME')}}</div>
            <div class="select-wrap">
              <div class="select"  @click="openDropDown('type')"
                   :class="{'error': validation.hasError('formData.type'),'blur':!userWrite.type}">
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
            <div class="item-form-title">{{$t('MODAL_REQUEST_FORM_TITLE_NAME')}}</div>
            <input type="text"
                   :placeholder="$t('MODAL_REQUEST_FORM_PLACEHOLDER_NAME')"
                   :class="{'error': validation.hasError('formData.name')}"
                   v-model="formData.name">
          </div>

          <div class="item-form">
            <div class="item-form-title"> {{$t('MODAL_REQUEST_FORM_TITLE_POSITION')}}</div>
            <input type="text"
                   :placeholder="$t('MODAL_REQUEST_FORM_PLACEHOLDER_POSITION')"
                   :class="{'error': validation.hasError('formData.position')}"
                   v-model="formData.position">
          </div>

          <div class="item-form">
            <div class="item-form-title">E-MAIL</div>
            <input type="text"
                   placeholder="example@mail.ru"
                   v-model="formData.email"
                   :class="{'error': validation.hasError('formData.email')}">
          </div>

          <div class="item-form">
            <div class="item-form-title">{{$t('MODAL_REQUEST_FORM_TITLE_PHONE')}}</div>
            <input v-mask="phoneMask"
                   @input="changeMask()"
                   placeholder="+7(999)999-99-99"
                   v-model="formData.phone"
                   :class="{'error': validation.hasError('formData.phone')}"
                   type="text">
          </div>

          <div class="item-form">
            <div class="item-form-title">{{$t('MODAL_REQUEST_FORM_TITLE_COUNTRY')}}</div>
            <div class="select-wrap">
              <input type="text"
                     @focus="dropDownsFlags.country=true"
                     @blur="dropDownsFlags.country=false"
                     v-model="userWrite.country"
                     :class="{'error': validation.hasError('formData.country')}"
                     :placeholder="$t('MODAL_REQUEST_FORM_PLACEHOLDER_COUNTRY')">
              <drop-down
                :open="dropDownsFlags.country"
                :options="countriesDropDown"
                :filter="userWrite.country"
                :dataType="'object'"
                @optionSelected="dropDownSelect('country',$event)"/>
            </div>
          </div>

          <div class="item-form">
            <div class="item-form-title">{{$t('MODAL_REQUEST_FORM_TITLE_CITY')}}</div>
            <input type="text"
                   v-model="formData.city"
                   :class="{'error': validation.hasError('formData.city')}"
                   :placeholder="$t('MODAL_REQUEST_FORM_PLACEHOLDER_CITY')">
          </div>
          <div class="item-form">
            <div class="item-form-title">{{$t('MODAL_REQUEST_FORM_TITLE_COMPANY')}}</div>
            <input type="text"
                   :placeholder="$t('MODAL_REQUEST_FORM_PLACEHOLDER_COMPANY')"
                   :class="{'error': validation.hasError('formData.company')}"
                   v-model="formData.company">
          </div>
          <div class="item-form">
            <div class="item-form-title">{{$t('MODAL_REQUEST_FORM_TITLE_PASSWORD')}}</div>
            <input type="password"
                   :placeholder="$t('MODAL_REQUEST_FORM_TITLE_PASSWORD')"
                   :class="{'error': validation.hasError('formData.password')}"
                   v-model="formData.password">
          </div>
          <div class="item-form">
            <div class="item-form-title">{{$t('MODAL_REQUEST_FORM_TITLE_PASSWORD_AGAIN')}}</div>
            <input type="password"
                   :placeholder="$t('MODAL_REQUEST_FORM_TITLE_PASSWORD_AGAIN')"
                   :class="{'error': validation.hasError('formData.passwordAgain')}"
                   v-model="formData.passwordAgain">
          </div>
          <div class="item-form">
            <div class="item-form-title">{{$t('MODAL_REQUEST_FORM_TITLE_MESSAGE')}}</div>
            <textarea maxlength="300" v-model="formData.message"
                      :class="{'error': validation.hasError('formData.message')}"></textarea>
          </div>
        </scroll-container>

        <div class="button-send-form" @click="sendForm($event)">
          {{$t('MODAL_REQUEST_FORM_BUTTON_SUBMIT')}}
        </div>
        <div class="user-agreement">
          {{$t('MODAL_REQUEST_FORM_PLACEHOLDER_AGREEMENT')}} <br>
          <span @click="openUserAgreement()"> {{$t('MODAL_REQUEST_FORM_PLACEHOLDER_AGREEMENT_LINK')}}</span>
        </div>
      </div>
    </div>

    <div class="message-wrapper" v-if="showMessageFlag">
      <div class="message">
        <div class="title">
          {{message.title}}
        </div>
        <div class="text" v-html="message.text">
        </div>
        <div class="button-close" @click="showMessageFlag=false">
          {{$t('MODAL_MESSAGE_UNDERSTAND')}}
        </div>
      </div>
    </div>
    <div class="close-button" @click="closeModal()">
      <img class="white-close-icon" src="../../../assets/images/close.svg" alt="close">
      <img class="gray-close-icon" src="../../../assets/images/close-gray.svg" alt="close">
    </div>
  </div>
</template>

<script src="./application-modal.js"></script>
<style scoped src="./application-modal.scss" lang="scss"></style>
