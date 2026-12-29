const {chromium}=require('playwright-core');
const fs=require('fs');
const label=process.argv[2], base='http://localhost/situ/';
(async()=>{
const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe'});
const results=[];
try{
 for(const width of [1440,390]){
  for(const slug of ['','road-construction/','log-in/']){
   const page=await browser.newPage({viewport:{width,height:900}});
   page.on('pageerror',e=>console.log('error',e.message));
   page.on('response',r=>{if(r.status()>=400)console.log('bad',r.status(),r.url())});
   await page.addInitScript(()=>{window.lcp=0;new PerformanceObserver(l=>window.lcp=l.getEntries().at(-1).startTime).observe({type:'largest-contentful-paint',buffered:true})});
   const res=await page.goto(base+slug);
   await page.waitForTimeout(400);
   const data=await page.evaluate(()=>{
    const nav=performance.getEntriesByType('navigation')[0];
    const assets=performance.getEntriesByType('resource').map(r=>[r.name.split('/').pop(),r.transferSize,r.initiatorType]);
    return {assets,bytes:assets.reduce((n,r)=>n+r[1],nav.transferSize),requests:assets.length+1,load:Math.round(nav.loadEventEnd),lcp:Math.round(window.lcp),width:document.body.scrollWidth};
   });
   console.log(width,slug||'home',res.status(),data.bytes,data.requests,data.load,data.lcp,data.width);
   results.push({width,slug,...data});
   if(!slug){
    await page.screenshot({path:__dirname+'/'+label+width+'.png'});
    await page.locator('.hero-next').click();
    await page.waitForTimeout(700);
    console.log('slide',await page.locator('.is-active h2').innerText());
    if(width===390){
     await page.locator('.menu-toggle').click();
     await page.locator('#main-nav>li>a').first().click();
     console.log('menu',await page.locator('#main-nav .dropdown').first().isVisible());
     await page.locator('.menu-toggle').click();
    }
    await page.locator('.situ-projects').evaluate(el=>el.scrollIntoView({block:'center'}));
    await page.waitForTimeout(600);
    console.log('projects',await page.locator('.project-one a').count());
    await page.locator('.tm-owl-carousel-4col').evaluate(el=>el.scrollIntoView({block:'center'}));
    await page.waitForTimeout(600);
    console.log('gallery',await page.locator('.tm-owl-carousel-4col img').count());
   }else if(slug==='log-in/'){
    await page.locator('.password-toggle').click();
    console.log('password',await page.locator('#situ-password').getAttribute('type'));
   }
   await page.close();
  }
 }
 fs.writeFileSync(__dirname+'/'+label+'.json',JSON.stringify(results));
}finally{await browser.close()}
})();
