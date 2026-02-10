<template>
  <div class="history">
    <client-only>
      <gallery :images="images" :index="index" @close="index = null" />
    </client-only>
    <page-title :title="$t('COMPANY_PAGE_TITLE')" />
    <div class="history-wrap">
      <company-menu />
      <div class="history-container">
        <div class="history-title">
          {{ $t('COMPANY_HISTORY_TITLE') }}
        </div>
        <div class="history-content">
          <div class="time-line"></div>
          <div class="history-item reverse">
            <div class="left">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_1994.jpg" alt="Timeline">
              </div>
            </div>
            <div class="center">
              <div class="start">
                <img src="../../../assets/images/history-start.svg" alt="Timeline">
              </div>
            </div>

            <div class="right">
              <div class="date">1994</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_1994') }}</div>

            </div>
          </div>
          <div class="history-item">
            <div class="left">
              <div class="date">1996</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_1996') }}</div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>

            <div class="right">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_1996.jpg" alt="Timeline">
              </div>
            </div>
          </div>
          <div class="history-item reverse">
            <div class="left">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2000.jpg" alt="Timeline">
              </div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="date">2000</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2000') }}</div>

            </div>
          </div>
          <div class="history-item ">
            <div class="left">
              <div class="date">2001</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2001') }}</div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2001.jpg" alt="Timeline">
              </div>
            </div>
          </div>
          <!--div class="history-item reverse">
            <div class="left">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2003.jpg" alt="Timeline">
              </div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="date">2003</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2003') }}</div>

            </div>
          </div-->
          <div class="history-item ">
 
            <div class="left">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2004.jpg" alt="Timeline">
              </div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="date">2004</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2004') }}</div>
            </div>
          </div>
          <div class="history-item reverse">
            <div class="left">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2005.jpg" alt="Timeline">
              </div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="date">2005</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2005') }}</div>

            </div>
          </div>
          <div class="history-item ">
            <div class="left">
              <div class="date">2006</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2006') }}</div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2006.jpg" alt="Timeline">
              </div>
            </div>
          </div>
          <div class="history-item reverse">
            <div class="left">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2007.jpg" alt="Timeline">
              </div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="date">2007</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2007') }}</div>

            </div>
          </div>
          <div class="history-item ">
            <div class="left">
              <div class="date">2010</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2010') }}</div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2010.jpg" alt="Timeline">
              </div>
            </div>
          </div>
          <div class="history-item reverse">
            <div class="left">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2011.jpg" alt="Timeline">
              </div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="date">2011</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2011') }}</div>

            </div>
          </div>
          <div class="history-item">
            <div class="left">
              <div class="date">2016</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2016') }}</div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2016.jpg" alt="Timeline">
              </div>
            </div>
          </div>
          <div class="history-item reverse">
            <div class="left">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2017.jpg" alt="Timeline">
              </div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="date">2017</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2017') }}</div>
            </div>
          </div>
          <div class="history-item ">
            <div class="left">
              <div class="date">2019</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2019') }}</div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2019.jpg" alt="Timeline">
              </div>
            </div>
          </div>

          <div class="history-item reverse">
            <div class="left">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2018.jpg" alt="Timeline">
              </div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="date">2020</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2020') }}</div>
            </div>
          </div>

          <div class="history-item ">
            <div class="left">
              <div class="date">2021</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2021') }}</div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2021.jpg" alt="Timeline">
              </div>
            </div>
          </div>

          <div class="history-item reverse">
            <div class="left">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2022.jpg" alt="Timeline">
              </div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="date">2021</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2022') }}</div>
            </div>
          </div>

          <div class="history-item reverse">
            <div class="left">
              <div class="date">2022</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2023') }}</div>
            </div>
            <div class="center">
              <div class="date-icon"></div>
            </div>
            <div class="right">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2018.jpg" alt="Timeline">
              </div>

            </div>
          </div>

          <div class="history-item reverse">
            <div class="left">
              <div class="image">
                <img class="image-gallery" src="../../../assets/images/history/Timeline_2018.jpg" alt="Timeline">
              </div>
            </div>
            <div class="center">
              <div class="date-icon">
              </div>
            </div>
            <div class="right">
              <div class="date">2024</div>
              <div class="text">{{ $t('COMPANY_HISTORY_TEXT_2024') }}</div>
            </div>
          </div>

        </div>
    </div>

  </div>

</div></template>


<script src="./history.js"></script>
<style scoped lang="scss" src="./history.scss"></style>
