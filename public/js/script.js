// public/js/script.js – StageConnect v2

document.addEventListener('DOMContentLoaded', function () {

  // ── Icônes Lucide ────────────────────────────────────────────────────────
  if (typeof lucide !== 'undefined') lucide.createIcons();

  // ── MODALES ──────────────────────────────────────────────────────────────
  function openModal(id) {
    const m = document.getElementById(id);
    if (m) m.classList.add('open');
  }
  function closeAllModals() {
    document.querySelectorAll('.modal').forEach(m => m.classList.remove('open'));
  }

  document.querySelectorAll('[data-modal-open]').forEach(btn =>
    btn.addEventListener('click', () => openModal(btn.dataset.modalOpen))
  );
  document.querySelectorAll('.modal').forEach(modal =>
    modal.addEventListener('click', e => { if (e.target === modal) closeAllModals(); })
  );
  document.querySelectorAll('.modal-close, [data-modal-close]').forEach(btn =>
    btn.addEventListener('click', closeAllModals)
  );

  // ── MODALE CANDIDATURE ───────────────────────────────────────────────────
  document.querySelectorAll('.apply-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const id    = this.dataset.subjectId;
      const title = this.dataset.subjectTitle;
      const hiddenInput = document.getElementById('apply_subject_id');
      const titleEl     = document.getElementById('apply_subject_title');
      if (hiddenInput) hiddenInput.value = id;
      if (titleEl)     titleEl.textContent = title;
      openModal('applyModal');
    });
  });

  // ── ASSISTANT IA (chat simulé) ───────────────────────────────────────────
  const chatBody  = document.getElementById('aiChatBody');
  const chatInput = document.getElementById('aiChatInput');
  const chatSend  = document.getElementById('aiChatSend');

  const aiReplies = [
    { keywords: ['postuler','candidature','comment postuler'], reply: 'Pour postuler, cliquez sur le bouton « Postuler » d\'un sujet. Rédigez une lettre de motivation personnalisée pour maximiser vos chances.' },
    { keywords: ['score','ia','match','correspondance','pourcentage'], reply: 'Le score IA est calculé en comparant vos compétences déclarées avec celles requises par le sujet. Plus le score est élevé, meilleure est la compatibilité. Pensez à mettre à jour vos compétences dans votre profil !' },
    { keywords: ['sujet','trouver','chercher','recherche'], reply: 'Utilisez la barre de recherche pour filtrer les sujets par titre, domaine ou compétences. Le tri par « Meilleur match IA » vous affiche les sujets les plus adaptés à votre profil.' },
    { keywords: ['statut','accepté','refusé','réponse','résultat'], reply: 'Votre statut de candidature est visible dans la section « Mes candidatures » en bas de la page. Les trois statuts possibles sont : En attente, Acceptée, Refusée.' },
    { keywords: ['réunion','rendez-vous','meeting','planning'], reply: 'Les réunions de suivi sont planifiées par votre encadrant une fois votre candidature acceptée. Vérifiez vos messages pour les notifications.' },
    { keywords: ['profil','compétences','modifier','mettre à jour'], reply: 'Pour améliorer votre score de matching, assurez-vous que vos compétences sont bien renseignées et à jour dans votre profil.' },
    { keywords: ['délai','deadline','date limite'], reply: 'Respectez les dates limites des sujets ! Au-delà de la deadline, il n\'est plus possible de postuler. Filtrez par date pour voir les sujets encore ouverts.' },
    { keywords: ['aide','help','support','assistance'], reply: 'Je suis là pour vous aider ! Posez-moi vos questions sur les candidatures, le matching IA, les sujets ou votre profil.' },
  ];

  function getAIReply(message) {
    const lower = message.toLowerCase();
    for (const item of aiReplies) {
      if (item.keywords.some(kw => lower.includes(kw))) return item.reply;
    }
    return 'Je suis votre assistant StageConnect ! Je peux vous aider avec : les candidatures, le score IA, la recherche de sujets, les statuts ou votre profil. Que souhaitez-vous savoir ?';
  }

  function addChatMessage(text, type) {
    if (!chatBody) return;
    const div = document.createElement('div');
    div.className = 'ai-message ' + type;
    div.textContent = text;
    chatBody.appendChild(div);
    chatBody.scrollTop = chatBody.scrollHeight;
  }

  function sendMessage() {
    if (!chatInput) return;
    const msg = chatInput.value.trim();
    if (!msg) return;
    addChatMessage(msg, 'user');
    chatInput.value = '';
    setTimeout(() => addChatMessage(getAIReply(msg), 'bot'), 500);
  }

  if (chatSend)  chatSend.addEventListener('click', sendMessage);
  if (chatInput) chatInput.addEventListener('keydown', e => { if (e.key === 'Enter') sendMessage(); });

  // ── FLASH MESSAGES (fermeture) ───────────────────────────────────────────
  document.querySelectorAll('.flash-close').forEach(btn => {
    btn.addEventListener('click', () => btn.closest('.flash').remove());
  });

  // ── CONFIRMATION SUPPRESSION ─────────────────────────────────────────────
  document.querySelectorAll('[data-confirm]').forEach(btn => {
    btn.addEventListener('click', function (e) {
      if (!confirm(this.dataset.confirm)) e.preventDefault();
    });
  });

  // ── NAVBAR SCROLL ────────────────────────────────────────────────────────
  const navbar = document.querySelector('.navbar');
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.style.boxShadow = window.scrollY > 20
        ? '0 4px 6px -1px rgba(0,0,0,.1)'
        : 'none';
    });
  }

});
