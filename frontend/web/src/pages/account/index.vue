<template>
    <div class="account">
      <page-title :title="$t('ACCOUNT_PAGE_TITLE')">
        <div class="logout" @click="logOut()">{{$t('ACCOUNT_PAGE_LOGOUT')}}</div>
      </page-title>
      <div class="account-content">
        <div class="tabs-container">
          <div class="tab-button"
               :class="{active: activeTab === 'managers'}"
               @click="activeTab = 'managers'">{{$t('ACCOUNT_PAGE_TAB_BUTTON_MANAGERS')}}</div>
          <div class="tab-button"
               :class="{active: activeTab === 'personal-data'}"
               @click="activeTab = 'personal-data'">{{$t('ACCOUNT_PAGE_TAB_BUTTON_PERSONAL_DATA')}}</div>
        </div>
        <div class="managers" v-if="activeTab === 'managers' && managers">
          <table class="managers-table">
            <thead>
            <tr>
              <td>{{$t('ACCOUNT_PAGE_TABLE_HEAD_CATEGORY')}}</td>
              <td>{{$t('ACCOUNT_PAGE_TABLE_HEAD_NAME')}}</td>
              <td>{{$t('ACCOUNT_PAGE_TABLE_HEAD_CITY')}}</td>
              <td>{{$t('ACCOUNT_PAGE_TABLE_HEAD_PHONE')}}</td>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(manager, index) in managers" :key="index">
              <td>{{manager.department}}</td>
              <td>{{translit(manager.name)}}</td>
              <td>{{manager.city}}</td>
              <td>
                <a :href="'tel:'+manager.phone">
                {{manager.phone}}<span v-if="manager.phoneExt">, {{$t('ACCOUNT_PAGE_PERSONAL_TITLE_PHONE_EXT')}} {{manager.phoneExt}}</span>
              </a>
                <button @click="openModal('application',manager)">{{$t('ACCOUNT_PAGE_BUTTON_CONTACT')}}</button>
              </td>
            </tr>

            </tbody>
          </table>
          <div class="mobile-managers">
            <div class="manager" v-for="(manager, index) in managers" :key="index">
              <div class="category">{{manager.department}}</div>
              <div class="name">{{translit(manager.name)}}</div>
              <div class="city">{{manager.city}}</div>
              <div class="phone"><a :href="'tel:'+manager.phone">{{manager.phone}}<span v-if="manager.phoneExt">, {{$t('ACCOUNT_PAGE_PERSONAL_TITLE_PHONE_EXT')}} {{manager.phoneExt}}</span></a></div>
              <button @click="openModal('application',manager)">{{$t('ACCOUNT_PAGE_BUTTON_CONTACT')}}</button>
            </div>
          </div>
        </div>
        <div class="personal-data" v-if="activeTab === 'personal-data' && personal">
          <div class="item-data name">
            <div class="title">{{$t('ACCOUNT_PAGE_PERSONAL_TITLE_NAME')}}</div>
            <input type="text" disabled v-model="personal.name">
          </div>
          <div class="item-data">
            <div class="title">{{$t('ACCOUNT_PAGE_PERSONAL_TITLE_CITY')}}</div>
            <input type="text" :disabled="disabledFlag" v-model="personal.city">
          </div>
          <div class="item-data">
            <div class="title">{{$t('ACCOUNT_PAGE_PERSONAL_TITLE_COMPANY')}}</div>
            <input type="text" :disabled="disabledFlag" v-model="personal.company">
          </div>
          <div class="item-data">
            <div class="title">{{$t('ACCOUNT_PAGE_PERSONAL_TITLE_PHONE')}}</div>
            <input type="text" disabled v-model="personal.phone">
          </div>
          <div class="item-data">
            <div class="title">E-MAIL</div>
            <input type="text" disabled v-model="personal.email">
          </div>
          <div class="item-data">
           <button @click="edit()">{{disabledFlag ? $t('ACCOUNT_PAGE_PERSONAL_TITLE_BUTTON_EDIT') :$t('ACCOUNT_PAGE_PERSONAL_TITLE_BUTTON_SAVE')}}</button>
          </div>
          <div class="item-data">
           <span @click="openModal('changePassword')">{{$t('ACCOUNT_PAGE_PERSONAL_TITLE_BUTTON_CHANGE_PASSWORD')}}</span>
          </div>
        </div>
      </div>
    </div>
</template>

<script src="./account.js"></script>
<style scoped lang="scss" src="./account.scss"></style>
