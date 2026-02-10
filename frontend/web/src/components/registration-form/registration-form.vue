<template>
    <div class="registration-form">
      <div class="back" @click="back()">
        <img src="../../assets/images/arrow-back.svg" alt="">
      </div>
      <div class="head">
      <div class="tab-button" :class="{'active':activeForm==='registration'}" @click="toggleTabForm('registration')">
        {{$t('REGISTRATION_FORM_TAB_REGISTRATION')}}
      </div>
        <div class="tab-button" :class="{'active':activeForm==='authorization'}" @click="toggleTabForm('authorization')">
          {{$t('REGISTRATION_FORM_TAB_SIGN')}}
        </div>
      </div>
      <div  class="registration-block" v-if="activeForm==='registration'">
        <form>
        <div class="item-container">
          <div class="item">
            <div class="title">
              {{$t('REGISTRATION_FORM_INPUT_NAME')}}
            </div>
            <input type="text"
                   maxlength="150"
                   autocomplete="new_name"
                   :class="{'error': validation.hasError('formData.name')}"
                   v-model.trim="formData.name"
                   :placeholder="$t('REGISTRATION_FORM_INPUT_NAME')">
          </div>
          <div class="item">
            <div class="title">
              {{$t('REGISTRATION_FORM_INPUT_POSITION')}}
            </div>
            <input
                    :class="{'error': validation.hasError('formData.position')}"
                    v-model.trim="formData.position"
                    autocomplete="new_position"
                    maxlength="250"
                    type="text"
                    :placeholder="$t('REGISTRATION_FORM_INPUT_POSITION')">
          </div>
        </div>
        <div class="item-container">
          <div class="item">
            <div class="title">
              Email
            </div>
            <input type="text"
                   :class="{'error': validation.hasError('formData.email')}"
                   v-model.trim="formData.email"
                   autocomplete="new_email"
                   placeholder="example@mail.ru">
          </div>

          <div class="item">
            <div class="title">
              {{$t('REGISTRATION_FORM_INPUT_PHONE')}}
            </div>
            <input  v-mask="phoneMask"
                    @input="changeMask()"
                    autocomplete="new_phone"
                    :class="{'error': validation.hasError('formData.phone')}"
                    v-model="formData.phone"
                    type="text"
                    placeholder="+7(999)999-99-99">
          </div>
        </div>
        <div class="item-container">
          <div class="item">
            <div class="title">
              {{$t('REGISTRATION_FORM_INPUT_REGION')}}
            </div>
            <div class="select-wrap">
              <input type="text"
                     class="select-item"
                     autocomplete="new_country"
                     @focus="focus.country=true"
                     @blur="closeDropDown('country')"
                     v-model.trim="userWrite.country"
                     :class="{'error': validation.hasError('formData.country')}"
                     :placeholder="$t('REGISTRATION_FORM_INPUT_REGION')">
            </div>
            <drop-down
              :open="focus.country"
              :options="dropDownsOptions.country"
              :dataType="'object'"
              :filter="userWrite.country"
              @optionSelected="dropDownSelect('country',$event)"/>
          </div>
          <div class="item">
            <div class="title">
              {{$t('REGISTRATION_FORM_INPUT_CITY')}}
            </div>
            <input type="text"
                   autocomplete="new_city"
                   v-model.trim="formData.city"
                   :class="{'error': validation.hasError('formData.city')}"
                   :placeholder="$t('REGISTRATION_FORM_INPUT_CITY')">
          </div>
        </div>
        <div class="item-container">
        <div class="item">
          <div class="title">
            {{$t('REGISTRATION_FORM_INPUT_COMPANY_NAME')}}
          </div>
          <input type="text"
                 v-model.trim="formData.company"
                 maxlength="250"
                 autocomplete="new_company"
                 :class="{'error': validation.hasError('formData.company')}"
                 :placeholder="$t('REGISTRATION_FORM_INPUT_COMPANY_NAME')">
        </div>
        <div class="item">
          <div class="title">
            {{$t('REGISTRATION_FORM_INPUT_AREA')}}
          </div>
          <div class="select-wrap">
            <input type="text"
                   class="select-item"
                   v-model.trim="userWrite.sphere"
                   autocomplete="new_sphere"
                   @focus="focus.sphere=true"
                   @blur="closeDropDown('sphere')"
                   :class="{'error': validation.hasError('formData.sphere')}"
                   :placeholder="$t('REGISTRATION_FORM_INPUT_AREA')">
          </div>
          <drop-down :filter="userWrite.sphere"
                     :open="focus.sphere"
                     :options="dropDownsOptions.sphere"
                     :dataType="'object'"
                     @optionSelected="dropDownSelect('sphere',$event)"/>
        </div>
      </div>
        <div class="item-container">
          <div class="item">
            <div class="title">
              {{$t('REGISTRATION_FORM_INPUT_PASSWORD')}}
            </div>
            <input type="password"
                   maxlength="60"
                   v-model="formData.password"
                   autocomplete="new_password"
                   :class="{'error': (validation.hasError('formData.password') ||formData.password.length >=60) }"
                   :placeholder="$t('REGISTRATION_FORM_INPUT_PASSWORD')">
          </div>
          <div class="item">
            <div class="title">
              {{$t('REGISTRATION_FORM_INPUT_PASSWORD_AGAIN')}}
            </div>
            <input type="password"
                   maxlength="60"
                   autocomplete="new_password_again"
                   v-model="formData.passwordAgain"
                   :class="{'error': validation.hasError('formData.passwordAgain')}"
                   :placeholder="$t('REGISTRATION_FORM_INPUT_PASSWORD_AGAIN')">
          </div>

        </div>
        </form>
        <button class="send"  @click="submit($event)">
          {{$t('REGISTRATION_FORM_BUTTON_REGISTRATION')}}
        </button>
        <div class="agreement">
          {{$t('REGISTRATION_FORM_AGREEMENT_TITLE')}} <span @click="openModal('agreement')">{{$t('REGISTRATION_FORM_AGREEMENT_LINK')}}</span>
        </div>

      </div>
      <div class="authorization-block" v-if="activeForm==='authorization'">
        <form>
        <div class="item-container">
          <div class="item">
            <div class="title">
              Email
            </div>
            <input type="text"
                   autocomplete="email"
                   :class="{error:authError}"
                   v-model.trim="authorizationFormData.email"
                   placeholder="example@mail.ru">
          </div>

          <div class="item">
            <div class="title">
              {{$t('REGISTRATION_FORM_INPUT_PASSWORD')}}
            </div>
            <input type="password"
                   autocomplete="old_password"
                   :class="{error:authError}"
                   v-model="authorizationFormData.password"
                   :placeholder="$t('REGISTRATION_FORM_INPUT_PASSWORD')">
          </div>
        </div>
        </form>

        <button class="send"  @click="login($event)">
          {{$t('REGISTRATION_FORM_BUTTON_SIGN')}}
        </button>
        <div class="forgot-password" @click="openModal('resetPassword')">
            {{$t('REGISTRATION_FORM_FORGOT_PASSWORD')}}
        </div>
      </div>
    </div>
</template>

<script scoped src="./registration-form.js"></script>

<style lang="scss" src="./registration-form.scss" scoped></style>
