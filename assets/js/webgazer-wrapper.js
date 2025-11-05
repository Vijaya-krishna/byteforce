// webgazer-wrapper.js
(function(){
  const LEFT_THRESH = 0.18;
  const RIGHT_THRESH = 0.82;
  const DEVIATION_SECONDS = 3;
  const MAX_FOULS = 3;
  let deviationStart = null;
  let foulCountLocal = 0;

  function sendFoul(userId){
    fetch('../php/foul.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ user_id: userId })
    }).then(r=>r.json()).then(j=> {
      console.log('foul response', j);
      if(j.status === 'suspended'){
        alert('Your session has been suspended due to repeated fouls.');
        window.location = '../index.html';
      }
    }).catch(e=>console.warn(e));
  }

  function startTracker(){
    if(typeof webgazer === 'undefined'){ console.warn('WebGazer not loaded'); return; }
    webgazer.setGazeListener(function(data, elapsedTime) {
      const userId = localStorage.getItem('user_id') || 0;
      if(!data){
        handleDeviation(true, userId);
        return;
      }
      const nx = data.x / window.innerWidth;
      const deviating = (nx < LEFT_THRESH) || (nx > RIGHT_THRESH);
      handleDeviation(deviating, userId);
    }).begin();
    console.log('WebGazer started');
  }

  function handleDeviation(deviating, userId){
    if(deviating){
      if(!deviationStart) deviationStart = Date.now();
      else if(Date.now() - deviationStart > DEVIATION_SECONDS * 1000){
        deviationStart = null;
        foulCountLocal++;
        if(userId > 0) sendFoul(userId);
        if(foulCountLocal >= MAX_FOULS){
          alert('Session suspended locally due to repeated fouls.');
          window.location = '../index.html';
        } else {
          console.warn('Warning foul', foulCountLocal);
        }
      }
    } else {
      deviationStart = null;
    }
  }

  window.startBrowserTracker = startTracker;
})();
