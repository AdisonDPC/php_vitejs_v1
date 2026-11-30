(function(){let e=document.createElement(`link`).relList;if(e&&e.supports&&e.supports(`modulepreload`))return;for(let e of document.querySelectorAll(`link[rel="modulepreload"]`))n(e);new MutationObserver(e=>{for(let t of e)if(t.type===`childList`)for(let e of t.addedNodes)e.tagName===`LINK`&&e.rel===`modulepreload`&&n(e)}).observe(document,{childList:!0,subtree:!0});function t(e){let t={};return e.integrity&&(t.integrity=e.integrity),e.referrerPolicy&&(t.referrerPolicy=e.referrerPolicy),t.credentials=e.crossOrigin===`use-credentials`?`include`:e.crossOrigin===`anonymous`?`omit`:`same-origin`,t}function n(e){if(e.ep)return;e.ep=!0;let n=t(e);fetch(e.href,n)}})();var e=`/build/assets/img/asset-javascript-rUa6gnWw.svg`,t=`/build/assets/img/asset-vite-DcBtz0py.svg`;function n(e){let t=0,n=n=>{t=n,e.innerHTML=`Count is ${t}`};e.addEventListener(`click`,()=>n(t+1)),n(0)}document.querySelector(`#app`).innerHTML=`
  <div>
    <a href="https://vitejs.dev" target="_blank">
      <img src="${t}" class="logo" alt="Vite logo" />
    </a>
    <a href="https://developer.mozilla.org/en-US/docs/Web/JavaScript" target="_blank">
      <img src="${e}" class="logo vanilla" alt="JavaScript logo" />
    </a>
    <h1>Hello Vite in PHP!</h1>
    <div class="card">
      <button id="counter" type="button"></button>
    </div>
    <p class="read-the-docs">
      Click on the Vite logo to learn more
    </p>
  </div>
`,n(document.querySelector(`#counter`)),console.log(`PHP ViteJS V1`),console.log(`prod`),console.log(`true`),console.log(`http://localhost`),console.log(`js/app.js`),console.log(`build`),console.log(`0.0.0.0`),console.log(`3000`),console.log(`http://localhost`),console.log(`8288`),console.log(`0.0.0.0`),console.log(`3000`),console.log(`php.devel.docker.com`),console.log(`3000`),console.log(`8288`),console.log(`mysql`),console.log(`192.168.1.111`),console.log(`3344`),console.log(`db_test`),console.log(``),console.log(``),console.log(``),console.log(`pokemons.json`),console.log(`phrases.json`);