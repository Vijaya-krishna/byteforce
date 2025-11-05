// fetch questions & render quiz interface on php/quiz.php
async function fetchQuestions(){
  const res = await fetch('../php/get_questions.php');
  if(!res.ok) return [];
  return await res.json();
}

function renderQuiz(questions){
  const container = document.getElementById('quiz');
  container.innerHTML = '';
  questions.forEach(q=>{
    const div = document.createElement('div');
    div.className = 'question';
    div.innerHTML = `<p><strong>${q.question}</strong></p>
      <label><input type="radio" name="q${q.id}" value="A"> A. ${q.option_a}</label><br>
      <label><input type="radio" name="q${q.id}" value="B"> B. ${q.option_b}</label><br>
      <label><input type="radio" name="q${q.id}" value="C"> C. ${q.option_c}</label><br>
      <label><input type="radio" name="q${q.id}" value="D"> D. ${q.option_d}</label>`;
    container.appendChild(div);
  });
}

document.addEventListener('DOMContentLoaded', async ()=>{
  const qs = await fetchQuestions();
  renderQuiz(qs);

  const submitBtn = document.getElementById('submitBtn');
  if(submitBtn){
    submitBtn.addEventListener('click', async ()=>{
      const answers = {};
      qs.forEach(q=>{
        const sel = document.querySelector(`input[name="q${q.id}"]:checked`);
        if(sel) answers[q.id] = sel.value;
      });
      const res = await fetch('../php/submit_answers.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({answers})
      });
      const data = await res.json();
      if(data.status === 'ok') {
        document.getElementById('result').innerText = 'Score: ' + data.score;
      } else {
        document.getElementById('result').innerText = 'Error submitting';
      }
    });
  }
});
