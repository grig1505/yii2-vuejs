<template>
    <div class="partners">
      <page-title :title="$t('COMPANY_PAGE_TITLE')"/>
      <div class="partners-wrap">
        <company-menu/>
        <div class="partners-container">
          <div class="partners-content">
            <div class="partners-title">
              {{$t('COMPANY_PARTNERS_TITLE')}}
            </div>
            <div class="partners-subtitle">
              {{$t('COMPANY_PARTNERS_SUPPLIERS')}}
            </div>
            <div class="logo-container">
              <!--<a href="https://www.akdenizchemson.com" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/akdeniz.png" alt="akdeniz"></a>
              <a href="https://www.akzonobel.com" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/AKZO_NOBEL.png" alt="AKZO_NOBEL"></a>
              <a href="https://www.basf.com" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/BASF.png" alt="BASF"></a>
              <a href="https://www.borealisgroup.com" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/BOREALIS.png" alt="BOREALIS"></a>
              <a href="https://www.buefa.de/en/composites/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/BUFA_COMPOSITE_SYSTEMS.png" alt="BUFA_COMPOSITE_SYSTEMS"></a>
              <a href="https://www.byk.com/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/BYK.png" alt="BYK"></a>
              <a href="http://www.dcc.com.tw/english/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/DCC.png" alt="DCC"></a>
              <a href="https://www.dsm.com/corporate/about/businesses/dsm-resins.html" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/DSM_COATING_RESINS.png" alt="DSM_COATING_RESINS"></a>
              <a href="https://www.dupont.com/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/DUPONT.png" alt="DUPONT"></a>
              <a href="https://corporate.evonik.com/en/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/EVONIK.png" alt="EVONIK"></a>
			        <a href="http://www.gzxcl.com.cn/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/logo_Guan.png" alt="WeiKem"></a>
              <a href="http://en.habich.com/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/HABICH.png" alt="HABICH"></a>
              <a href="https://www.hexion.com/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/HEXION.png" alt="HEXION"></a>
              <a href="https://www.klkoleo.com" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/KLK.png" alt="KLK"></a>
              <a href="https://www.lakeland-labs.co.uk/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/LAKELAND_LABORATORIES.png" alt="LAKELAND_LABORATORIES"></a>
              <a href="https://www.lomonbillions.global/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/LOMON_BILLIONS_GROUP.png" alt="LOMON_BILLIONS_GROUP"></a>
              <a href="https://www.marubeni.com/en/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/MARUBENI_CHEMIX_CORPORATION.png" alt="MARUBENI_CHEMIX_CORPORATION"></a>
              <a href="http://www.meihuagrp.com/en/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/MEIHUA_GROUP.png" alt="MEIHUA_GROUP"></a>
              <a href="https://www.mitsuichem.com" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/MITSUI_CO.png" alt="MITSUI_CO"></a>
              <a href="https://www.mokate.eu/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/MOKATE.png" alt="MOKATE"></a>
              <a href="https://nabaltec.de/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/NABALTEC.png" alt="NABALTEC"></a>
              <a href="https://www.pcc-exol.eu/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/PCC_EXOL.png" alt="PCC_EXOL"></a>
              <a href="https://www.peter-greven.de/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/PETER_GREVEN.png" alt="PETER_GREVEN"></a>
              <a href="https://www.petronas.com/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/PETRONAS.png" alt="PETRONAS"></a>
              <a href="https://www.trustchem.eu/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/RUST_CHEM_TOYOINK.png" alt="RUST_CHEM_TOYOINK"></a>
              <a href="https://www.sika.com/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/SIKA.png" alt="SIKA"></a>
              <a href="https://www.solvay.com" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/SOLVAY.png" alt="SOLVAY"></a>
              <a href="https://www.synthomer.com" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/SYNTHOMER.png" alt="SYNTHOMER"></a>
              <a href="https://www.toray.com" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/TORAY.png" alt="TORAY"></a>
              <a href="http://www.tongchem.com/" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/TONGCHEM.png" alt="TONGCHEM"></a>
              <a href="http://www.weikem.com" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/WeiKem.png" alt="WeiKem"></a>
              <a href="https://extrasil.com" rel="nofollow" target="_blank"><img src="../../../assets/images/partners/cometam.png" alt="комета"></a>-->
            </div>
          </div>
        </div>
      </div>
    </div>
</template>

<script src="./partners.js"></script>
<style scoped src="./partners.scss" lang="scss"></style>