<script setup lang="ts">
import type {
  AdPersonamRow,
  AnonymizationEntity,
  BrandingId,
  BrandingProfile,
  DashboardAction,
  DashboardGate,
  DashboardKpi,
  DashboardStep,
  DocumentWorkflowStep,
  CompetencyFinding,
  ExportFormat,
  FeedbackGuideCard,
  Instrument,
  Metric,
  ProfileAccount,
  ReadinessCheck,
  Recommendation,
  ReportQualityItem,
  ReportChapter,
  ReportType,
  ReportTypeOption,
  ResearchCoverageItem,
  ResearchSource,
  SynthesisBlock,
  UploadSlot,
  Workspace,
} from './shared/types/prototype'
import DocumentIntakeWorkflow from './components/assessment/DocumentIntakeWorkflow.vue'
import CaseSidebar from './components/case/CaseSidebar.vue'
import DashboardOverview from './components/dashboard/DashboardOverview.vue'
import ResearchWorkflowPanel from './components/research/ResearchWorkflowPanel.vue'
import FeedbackGuidesPanel from './components/report/FeedbackGuidesPanel.vue'
import ReportQualityPanel from './components/report/ReportQualityPanel.vue'
import WorkbenchHeader from './components/shell/WorkbenchHeader.vue'
import { anonymizeText, buildAnonymizationKeyMarkdown } from './utils/anonymization'
import { buildAssessmentInputPayloads, buildCasePayload } from './utils/backend-payloads'
import {
  adPersonamJudgement,
  buildExecutiveHeadline,
  buildReportLeadText,
  safeFilePart,
} from './utils/report-formatting'
import { buildPrototypeExportState, parsePrototypeExportState } from './utils/prototype-state'

useHead({
  title: 'Executive and Talent Assessment Intelligence',
  meta: [
    { name: 'viewport', content: 'width=device-width, initial-scale=1' },
  ],
})

const workspaces: Array<{ id: Workspace, label: string }> = [
  { id: 'assessment', label: 'Assessment' },
  { id: 'anonymize', label: 'Anonymisierung' },
  { id: 'research', label: 'Background-Check' },
  { id: 'reports', label: 'Reports & Feedback' },
]

const brandingProfiles: BrandingProfile[] = [
  {
    id: 'slup',
    name: 'Schluchter, Licci & Partner',
    status: 'aktiv',
    description: 'Standard fuer Selektionsberichte nach anonymem Zielbericht.',
    icon: '/slup-icon.png',
    accent: '#10a8c7',
  },
  {
    id: 'roedter',
    name: 'Dr. Roedter Consulting',
    status: 'aktiv',
    description: 'Alternative mit Roedter-Logo und ruhiger Executive-CI.',
    icon: '/roedter-icon.png',
    accent: '#2d2a7a',
  },
  {
    id: 'chefaerzte',
    name: 'Chefaerzte-Consulting',
    status: 'reserviert',
    description: 'Brandingplatz reserviert. Inhalte, Farben und Logo folgen.',
    accent: '#45606d',
  },
  {
    id: 'ypc',
    name: 'Your Personality Counts',
    status: 'reserviert',
    description: 'Reserviert fuer Privatkundenberichte. Inhalte folgen.',
    accent: '#7a3f8f',
  },
]

const activeWorkspace = ref<Workspace>('assessment')
const selectedBranding = ref<BrandingId>('slup')
const selectedReportType = ref<ReportType>('selection')
const selectedExportFormat = ref<ExportFormat>('pdf')
const recommendation = ref<Recommendation>('Ja, aber')
const finalApproved = ref(false)
const exportReviewedBy = ref('Dr. Roedter')
const exportReviewNote = ref('Anonymisierte Datenbasis, Red Flags, offene Fragen und Empfehlung fachlich geprueft.')
const anonymizedConfirmed = ref(false)
const interpretationReviewed = ref(false)
const activeProfileId = ref('P001')
const reportGenerated = ref(false)
const reportGeneratedAt = ref('')
const anonymizationPrepared = ref(false)
const prototypeImportStatus = ref('')
const prototypeImportError = ref('')
const anonymizationBackendStatus = ref('')
const anonymizationBackendError = ref('')
const backendCaseId = ref<number | null>(null)
const backendSyncStatus = ref('')
const backendSyncError = ref('')
const backendDraftReadiness = ref('')
const backendFinalExportAllowed = ref(false)
const backendReadinessChecklist = ref<ReadinessCheck[]>([])
const backendDetectedInstruments = ref<string[]>([])
const backendMissingInputs = ref<string[]>([])
const backendUploadSummary = ref('')
const backendNormalizedProfiles = ref<string[]>([])
const backendRecommendation = ref('')
const backendExecutiveHeadline = ref('')
const backendExecutiveSummary = ref('')
const backendKeyMetrics = ref<Metric[]>([])
const backendSynthesisBlocks = ref<SynthesisBlock[]>([])
const backendRedFlags = ref<string[]>([])
const backendOpenQuestions = ref<string[]>([])
const backendConsistencyChecks = ref<string[]>([])
const backendCompetencies = ref<CompetencyFinding[]>([])
const backendDevelopmentSupport = ref<string[]>([])
const backendClientFeedbackGuide = ref('')
const backendAssessedFeedbackGuide = ref('')
const backendExportStatus = ref('')
const backendExportError = ref('')
const backendExportDownloadUrl = ref('')
const backendBusy = ref(false)
const documentsReviewed = ref(false)

const profileAccounts = reactive<ProfileAccount[]>([
  {
    id: 'P001',
    label: 'Profil 001 - XY',
    subjectKey: 'P001 / XY',
    role: 'Head International Sales',
    organization: 'ORG001 / Zielunternehmen',
    status: 'In Bearbeitung',
  },
])

const caseMeta = reactive({
  title: 'Case 001 - anonymisierte Potentialanalyse',
  subjectKey: 'P001 / XY',
  role: 'Head International Sales',
  organization: 'ORG001 / Zielunternehmen',
})

const reportTypeOptions: ReportTypeOption[] = [
  {
    id: 'selection',
    label: 'Selektion',
    title: 'Selektionsbericht',
    description: 'Entscheidungsorientierter Bericht fuer Besetzung, Promotion oder Shortlist-Entscheidung.',
    audience: 'CHRO, CEO, Verwaltungsrat, Hiring Committee',
  },
  {
    id: 'development',
    label: 'Entwicklung',
    title: 'Entwicklungsbericht',
    description: 'Entwicklungsorientierter Bericht mit Potenzial, Lernfeldern und konkreten Entwicklungshebeln.',
    audience: 'Talent Development, Fuehrungskraft, Coach, HR Business Partner',
  },
  {
    id: 'teamfit',
    label: 'Teampassung',
    title: 'Teampassungsbericht',
    description: 'Passungsbericht fuer Teamkontext, Schnittstellen, Kultur, Konfliktrisiken und komplementaere Staerken.',
    audience: 'CEO, Team Lead, CHRO, Organisationsentwicklung',
  },
]

const rawInputs = reactive({
  roleProfile: 'Rolle verlangt internationale Steuerung, Stakeholder-Mobilisierung, kommerzielle Umsetzungskraft und klare Fuehrung an Schnittstellen.',
  adPersonamSoll: 'Belastbarkeit 73, Sozialmotivation 87, Leistungsmotivation 93, Machtmotivation 70, Dynamiker Ehrgeiziger 84, Dynamiker Innovativer 80.',
  adPersonamIst: 'Belastbarkeit 83, Sozialmotivation 80, Leistungsmotivation 90, Machtmotivation 75, Verantwortungsbewusster Stabiler 96.',
  hogan: 'HBRI 92. Perzentil, Soziale Umgaenglichkeit niedrig, Anerkennung niedrig, keine deutlichen HDS-Risiken.',
  bip: 'Hohe Handlungsorientierung, Gewissenhaftigkeit, Belastbarkeit und Sensitivitaet; harmonischer Kommunikationsstil.',
})

const uploadSlots = reactive<UploadSlot[]>([
  {
    id: 'hogan',
    label: 'Hogan Reports',
    description: 'Potential, Risiko, Werte und FLASH als PDF, DOCX oder Textdatei.',
    accepted: '.pdf,.docx,.txt,.md,.csv',
    required: true,
    files: [],
  },
  {
    id: 'bip',
    label: 'BIP Profil',
    description: 'Anonymisierter BIP-Bericht als PDF oder DOCX.',
    accepted: '.pdf,.docx,.txt,.md,.csv',
    required: true,
    files: [],
  },
  {
    id: 'adpersonam',
    label: 'adPersonam Ist- und Soll-Profil',
    description: 'Ist-Profil, Soll-Profil und ggf. Kurzanleitung als PDF, DOCX oder Textdatei.',
    accepted: '.pdf,.docx,.txt,.md,.csv',
    required: true,
    files: [],
  },
  {
    id: 'cv',
    label: 'CV / Lebenslauf',
    description: 'Nur anonymisierter CV, LinkedIn-Export oder strukturierter Lebenslauf.',
    accepted: '.pdf,.docx,.txt,.md,.csv',
    required: false,
    files: [],
  },
  {
    id: 'certificates',
    label: 'Zeugnisse / Referenzunterlagen',
    description: 'Nur anonymisierte Zeugnisse, Referenzen oder Zusatzmaterialien.',
    accepted: '.pdf,.docx,.txt,.md,.csv',
    required: false,
    files: [],
  },
])

const uploadFilesBySlot = reactive<Record<string, File[]>>({})

const anonymizationFiles = reactive<string[]>([])

const anonymizationSourceText = ref(`Dr. Maria Muster ist seit 2022 Head International Sales bei Beispiel AG in Zuerich. Maria Muster fuehrte zuvor ein Team bei Demo Pharma und berichtet an Thomas Beispiel.`)

const anonymizationEntities = reactive<AnonymizationEntity[]>([
  {
    id: 1,
    type: 'person',
    original: 'Dr. Maria Muster',
    replacement: 'P001',
    note: 'Kandidatin / assessierte Person',
  },
  {
    id: 2,
    type: 'person',
    original: 'Maria Muster',
    replacement: 'P001',
    note: 'Kurzform gleicher Person',
  },
  {
    id: 3,
    type: 'organization',
    original: 'Beispiel AG',
    replacement: 'ORG001',
    note: 'Zielunternehmen',
  },
  {
    id: 4,
    type: 'organization',
    original: 'Demo Pharma',
    replacement: 'ORG002',
    note: 'Vorherige Arbeitgeberin',
  },
  {
    id: 5,
    type: 'location',
    original: 'Zuerich',
    replacement: 'LOC001',
    note: 'Ort',
  },
])

const researchBrief = reactive({
  subject: 'P001',
  targetName: '',
  organization: 'Zielunternehmen',
  role: 'Head International Sales',
  question: 'Welche oeffentlichen Signale, Red Flags und Gespraechsaufhaenger sind fuer die Zielrolle relevant?',
  prompt: `Conduct a comprehensive, source-based executive background check for the following person or candidate.

Research target:
- Person/candidate: {{person_or_candidate}}
- Current or target organization: {{organization}}
- Target role/context: {{role_context}}
- Research purpose: preparation for an executive assessment, selection, promotion, succession, or CHRO/CEO discussion.

Scope and boundaries:
- Use only lawful, relevant, publicly accessible sources.
- Do not infer protected characteristics or private information that is not relevant to the role.
- Do not treat rumours, social media opinions, or unverified allegations as facts.
- If information is ambiguous, outdated, missing, or identity matching is uncertain, mark it explicitly as a gap or hypothesis.

Search systematically across these source categories before synthesizing:
1. Official company sources: website, leadership page, annual reports, press releases, investor relations.
2. Professional profile sources: LinkedIn, conference bios, board or association profiles.
3. Public registers and formal records where lawful and relevant.
4. News and industry media.
5. Publications, interviews, podcasts, speeches, panels, presentations.
6. Reputation signals: awards, controversies, sanctions, litigation mentions, abrupt role changes, public stakeholder reactions.
7. Context sources: company performance, market environment, transformation pressure, governance or culture signals.

For every finding, provide:
- finding summary
- exact source URL or citation
- publication date or access date
- source category
- credibility rating: High / Medium / Low
- relevance to the target role: High / Medium / Low
- distinguish fact, opinion, inference, and hypothesis
- identify inconsistencies with other sources
- identify gaps requiring clarification
- confidence level: High / Medium / Low

Output structure:
1. Executive summary
2. Source coverage table
3. Chronology of relevant career and public signals
4. Positive indicators for the role
5. Red flags and risk signals
6. Inconsistencies and open questions
7. Suggested interview or reference-check questions
8. Integrated executive risk assessment

In the integrated risk assessment, separate:
- verified facts
- plausible interpretations
- unresolved hypotheses
- decision-relevant risks
- recommended follow-up before a final decision.`
})

const promptCopied = ref(false)

const instruments = reactive<Instrument[]>([
  {
    name: 'adPersonam Soll-Profil',
    status: 'vorhanden',
    summary: 'Rollenanforderung und Soll-Ist-Passung als Referenzrahmen.',
  },
  {
    name: 'adPersonam Ist-Profil',
    status: 'vorhanden',
    summary: 'Psychoneurale Passung, Grundtypus, Belastbarkeit und Motivationsstruktur.',
  },
  {
    name: 'Hogan Potential / Risiko / Werte / FLASH',
    status: 'vorhanden',
    summary: 'Verhalten, Motive, Derailer und kognitive Indikatoren.',
  },
  {
    name: 'BIP',
    status: 'vorhanden',
    summary: 'Berufliches Selbstbild, Arbeitsstil, soziale Kompetenzen und Belastbarkeit.',
  },
])

const metrics = reactive<Metric[]>([
  {
    label: 'adPersonam Potenzialpassung',
    value: '83 %',
    detail: 'Soll: 81 %',
  },
  {
    label: 'HBRI',
    value: '92. Pzt.',
    detail: 'Critical Thinker / Top 8 %',
  },
  {
    label: 'Dominanter Typus',
    value: '96 %',
    detail: 'Stabiler-verantwortungsbewusster Typus',
  },
])

const synthesisBlocks = reactive<SynthesisBlock[]>([
  {
    title: 'Intellektuelles Fundament',
    tone: 'blue',
    bullets: [
      'HBRI 92. Perzentil; komplexe Information wird schnell strukturiert.',
      'Analytische Priorisierung auch bei unvollstaendiger Information.',
      'Staerke liegt in Substanz, Genauigkeit und Umsetzungsorientierung.',
    ],
  },
  {
    title: 'Psychoneurale Persoenlichkeitsstruktur',
    tone: 'green',
    bullets: [
      'Belastbarkeit ueber Soll; unter Druck berechenbar.',
      'Machtpotenzial vorhanden, aber nicht zwingend spontan sichtbar.',
      'Operative Exzellenz: Disziplin, Gewissenhaftigkeit und Verbindlichkeit.',
    ],
  },
  {
    title: 'Kritische Entwicklungsfelder',
    tone: 'amber',
    bullets: [
      'Sichtbarkeit und Mobilisierungswirkung muessen gezielt aufgebaut werden.',
      'Harmoniepraeferenz kann klare Leistungsgespraeche erschweren.',
      'Strategische Visionskraft braucht Sparring und externen Input.',
    ],
  },
  {
    title: 'Entwicklungsunterstuetzung',
    tone: 'purple',
    bullets: [
      'Individuelles Coaching zu Fuehrungspraesenz.',
      'Konfrontations- und Stakeholdertraining.',
      'Strategisches Sparring fuer Zukunftsbild und Positionierung.',
    ],
  },
])

const adPersonamRows = reactive<AdPersonamRow[]>([
  { area: 'Belastbarkeit', soll: 73, ist: 83 },
  { area: 'Sozialmotivation', soll: 87, ist: 80 },
  { area: 'Leistungsmotivation', soll: 93, ist: 90 },
  { area: 'Machtmotivation', soll: 70, ist: 75 },
  { area: 'Dynamiker - Ehrgeiziger', soll: 84, ist: 84 },
  { area: 'Dynamiker - Innovativer', soll: 80, ist: 72 },
  { area: 'Stabiler - Verantwortungsbewusster', soll: 84, ist: 96 },
  { area: 'Stabiler - Empathischer', soll: 76, ist: 78 },
])

const competencyFindings = reactive<CompetencyFinding[]>([
  {
    competence: 'Analytik & Strategie',
    requirement: 'Marktdaten interpretieren, strategisch denken, komplexe Entscheidungen treffen.',
    finding: 'Aussergewoehnlich stark. Vernetzt komplexe Information praezise; Fokus eher taktisch als visionaer.',
    level: 'Hoch',
  },
  {
    competence: 'Umsetzungskraft',
    requirement: 'Ziele konsequent verfolgen, Projekte zu Ende bringen, Ergebnisorientierung.',
    finding: 'Sehr stark. Hohe Handlungsorientierung, Ausdauer und Gewissenhaftigkeit.',
    level: 'Hoch',
  },
  {
    competence: 'Belastbarkeit',
    requirement: 'Druck, Reisetätigkeit und internationale Komplexitaet aushalten.',
    finding: 'Uebertrifft Anforderung. Bleibt unter Stress ruhig, belastbar und berechenbar.',
    level: 'Hoch',
  },
  {
    competence: 'Mitarbeiterfuehrung',
    requirement: 'Coachen, Vertrauen aufbauen, klare Erwartungen setzen.',
    finding: 'Empathisch und vertrauenswuerdig. Risiko: Mitarbeitende werden zu wenig in die Pflicht genommen.',
    level: 'Mittel',
  },
  {
    competence: 'Inspirationskraft',
    requirement: 'Intern Begeisterung wecken, Stakeholder mobilisieren, WoW-Faktor verkoerpern.',
    finding: 'Kritische Luecke. Wirkung entsteht eher ueber Sachlogik als ueber spontane Mobilisierung.',
    level: 'Niedrig',
  },
  {
    competence: 'Durchsetzungsstaerke',
    requirement: 'Direkt und konsequent einschreiten, auch unbequeme Wahrheiten ansprechen.',
    finding: 'Zwiespaeltig: Potenzial vorhanden, Konfrontation wird aber nicht automatisch gesucht.',
    level: 'Zwiespältig',
  },
])

const researchSources = reactive<ResearchSource[]>([
  {
    title: 'Unternehmenswebsite / Rolleninformationen',
    url: 'https://example.com/company',
    type: 'Organisation',
    relevance: 'hoch',
  },
  {
    title: 'LinkedIn / oeffentliches Profil',
    url: 'https://example.com/profile',
    type: 'Person',
    relevance: 'mittel',
  },
  {
    title: 'Medien- oder Branchenquelle',
    url: 'https://example.com/news',
    type: 'Kontext',
    relevance: 'niedrig',
  },
])

const reportChapters = reactive<ReportChapter[]>([
  {
    number: '01',
    title: 'Titelblatt',
    purpose: 'Branding, Vertraulichkeit, Case-Schluessel, Zielrolle und Datum.',
    state: 'befuellt',
  },
  {
    number: '02',
    title: 'Inhaltsverzeichnis',
    purpose: 'Vorbereitete Berichtnavigation fuer finalen PDF-/DOCX-Export.',
    state: 'befuellt',
  },
  {
    number: '03',
    title: 'Management Summary & Empfehlung',
    purpose: 'C-Level-Kernaussage, Empfehlungsskala, Bedingungen und Red Flags.',
    state: 'befuellt',
  },
  {
    number: '04',
    title: 'Ausgangslage und Rollenanforderung',
    purpose: 'Soll-Profil, Kontext, Erfolgslogik und Entscheidungssituation.',
    state: 'vorbereitet',
  },
  {
    number: '05',
    title: 'Methodik und Datenbasis',
    purpose: 'Upload-Status, BIP, Hogan, adPersonam Ist/Soll, CV, Zeugnisse und Qualitaetsgate.',
    state: 'befuellt',
  },
  {
    number: '06',
    title: 'Persoenlichkeits- und Leadership-Profil',
    purpose: 'Integrierte Interpretation der Profile in Berichtssprache.',
    state: 'vorbereitet',
  },
  {
    number: '07',
    title: 'Soll-Ist-Passung und Fuehrungskompetenzen',
    purpose: 'adPersonam Soll-Ist-Tabelle, Kompetenzmatrix, Niveau, Delta, Evidenz und Entwicklungslogik.',
    state: 'befuellt',
  },
  {
    number: '08',
    title: 'Risiken, Red Flags und offene Fragen',
    purpose: 'Systematische Entscheidungsrisiken und Prueffragen.',
    state: 'vorbereitet',
  },
  {
    number: '09',
    title: 'Entwicklungsempfehlung und Feedback-Leitfaeden',
    purpose: 'Auftraggeber- und Personenfeedback getrennt formuliert.',
    state: 'befuellt',
  },
  {
    number: '10',
    title: 'Anhang',
    purpose: 'Quellen, Instrumentenhinweise, Skalenlogik und Anonymisierungsschluessel-Hinweis.',
    state: 'vorbereitet',
  },
])

const selectedBrandingProfile = computed<BrandingProfile>(() => {
  return brandingProfiles.find(profile => profile.id === selectedBranding.value) ?? brandingProfiles[0]!
})

const activeProfile = computed<ProfileAccount>(() => {
  return profileAccounts.find(profile => profile.id === activeProfileId.value) ?? profileAccounts[0]!
})

const selectedReportTypeOption = computed<ReportTypeOption>(() => {
  return reportTypeOptions.find(option => option.id === selectedReportType.value) ?? reportTypeOptions[0]!
})

const anonymizedPreview = computed(() => {
  return anonymizeText(anonymizationSourceText.value, anonymizationEntities)
})

const anonymizationKeyMarkdown = computed(() => {
  return buildAnonymizationKeyMarkdown(caseMeta, anonymizationEntities)
})

const uploadedFileCount = computed(() => {
  return uploadSlots.reduce((total, slot) => total + slot.files.length, 0)
})

const requiredUploadCount = computed(() => {
  return uploadSlots.filter(slot => slot.required).length
})

const completedRequiredUploadCount = computed(() => {
  return uploadSlots.filter(slot => slot.required && slot.files.length > 0).length
})

const missingRequiredUploads = computed(() => {
  return uploadSlots.filter(slot => slot.required && slot.files.length === 0)
})

const missingRequiredUploadLabels = computed(() => {
  return missingRequiredUploads.value.map(slot => slot.label)
})

const availableInstrumentCount = computed(() => {
  return instruments.filter(instrument => instrument.status === 'vorhanden').length
})

const hasSollProfile = computed(() => {
  return instruments.some(instrument => instrument.name.includes('Soll') && instrument.status === 'vorhanden')
})

const dataQuality = computed(() => {
  if (!hasSollProfile.value) {
    return {
      label: 'Keine Rollenfit-Aussage',
      detail: 'Das adPersonam Soll-Profil fehlt.',
      status: 'blocked',
    }
  }

  if (availableInstrumentCount.value < 3) {
    return {
      label: 'Hypothesenmodus',
      detail: 'Fuer eine finale Empfehlung braucht es Soll-Profil, Rollenbeschreibung und mindestens zwei Instrumente.',
      status: 'warning',
    }
  }

  return {
    label: 'Empfehlung moeglich',
    detail: 'Soll-Profil, Rollenbezug und mehrere Instrumente liegen vor.',
    status: 'ready',
  }
})

const approvalGateCount = computed(() => {
  return [
    anonymizedConfirmed.value,
    interpretationReviewed.value,
    finalApproved.value,
    exportReviewedBy.value.trim().length > 0,
    exportReviewNote.value.trim().length > 0,
  ].filter(Boolean).length
})

const dashboardKpis = computed<DashboardKpi[]>(() => {
  return [
    {
      label: 'Pflichtprofile',
      value: `${completedRequiredUploadCount.value}/${requiredUploadCount.value}`,
      detail: missingRequiredUploads.value.length
        ? `Offen: ${missingRequiredUploads.value.map(slot => slot.label).join(', ')}`
        : `${uploadedFileCount.value} Datei(en) insgesamt hochgeladen`,
      status: missingRequiredUploads.value.length ? 'blocked' : 'ready',
    },
    {
      label: 'Instrumente',
      value: `${availableInstrumentCount.value}/${instruments.length}`,
      detail: hasSollProfile.value ? 'Soll-Profil vorhanden' : 'Soll-Profil fehlt',
      status: hasSollProfile.value && availableInstrumentCount.value >= 3 ? 'ready' : 'warning',
    },
    {
      label: 'Bericht',
      value: reportGenerated.value ? 'Erstellt' : 'Entwurf',
      detail: reportGenerated.value ? `Letzte Erstellung: ${reportGeneratedAt.value}` : 'Noch nicht aus Dokumenten generiert',
      status: reportGenerated.value ? 'ready' : 'neutral',
    },
    {
      label: 'Freigabe',
      value: `${approvalGateCount.value}/5`,
      detail: exportApprovalReady.value ? 'Export freigegeben' : 'Review und finale Empfehlung offen',
      status: exportApprovalReady.value ? 'ready' : 'warning',
    },
  ]
})

const dashboardSteps = computed<DashboardStep[]>(() => {
  return [
    {
      id: 'assessment',
      label: 'Assessment',
      detail: missingRequiredUploads.value.length
        ? `${missingRequiredUploads.value.length} Pflichtslot(s) offen`
        : 'Profile bereit fuer Synthese',
      status: missingRequiredUploads.value.length ? 'blocked' : 'ready',
    },
    {
      id: 'anonymize',
      label: 'Anonymisierung',
      detail: anonymizationPrepared.value ? 'Schluessel vorbereitet' : 'Schluessel noch vorbereiten',
      status: anonymizationPrepared.value ? 'ready' : 'warning',
    },
    {
      id: 'research',
      label: 'Background-Check',
      detail: researchBrief.targetName.trim() ? 'Suchbriefing personalisiert' : 'Briefing als Vorlage bereit',
      status: researchBrief.targetName.trim() ? 'ready' : 'neutral',
    },
    {
      id: 'reports',
      label: 'Report',
      detail: exportApprovalReady.value ? 'Export moeglich' : reportGenerated.value ? 'Review offen' : 'Entwurf fehlt',
      status: exportApprovalReady.value ? 'ready' : reportGenerated.value ? 'warning' : 'neutral',
    },
  ]
})

const dashboardNextAction = computed<DashboardAction>(() => {
  if (missingRequiredUploads.value.length) {
    return {
      label: `Pflichtdokumente hochladen: ${missingRequiredUploads.value.map(slot => slot.label).join(', ')}`,
      workspace: 'assessment',
      kind: 'navigate',
    }
  }

  if (!reportGenerated.value) {
    if (uploadedFileCount.value && !documentsReviewed.value) {
      return {
        label: 'Dokumentenlage und Erkennung im Assessment-Bereich pruefen',
        workspace: 'assessment',
        kind: 'navigate',
      }
    }

    return {
      label: 'Bericht aus den hochgeladenen Dokumenten erstellen',
      workspace: 'assessment',
      kind: 'generate',
    }
  }

  if (!anonymizedConfirmed.value || !interpretationReviewed.value || !finalApproved.value) {
    return {
      label: 'Finalen Review und Freigaben im Report abschliessen',
      workspace: 'reports',
      kind: 'navigate',
    }
  }

  return {
    label: backendCaseId.value ? 'Backend-Export erstellen' : 'PDF-Dialog fuer lokalen Export oeffnen',
    workspace: 'reports',
    kind: 'export',
  }
})

const dashboardGates = computed<DashboardGate[]>(() => {
  return [
    {
      label: 'Anonymisierte Datenbasis',
      detail: anonymizedConfirmed.value
        ? 'Datenbasis ist fuer Review und Export bestaetigt.'
        : 'Vor Export bestaetigen, dass keine identifizierenden Originaldaten im Reportprozess verbleiben.',
      status: anonymizedConfirmed.value ? 'ready' : 'warning',
    },
    {
      label: 'Pflichtprofile vollstaendig',
      detail: missingRequiredUploads.value.length
        ? `Es fehlen noch: ${missingRequiredUploads.value.map(slot => slot.label).join(', ')}.`
        : 'Hogan, BIP und adPersonam sind fuer die Synthese vorhanden.',
      status: missingRequiredUploads.value.length ? 'blocked' : 'ready',
    },
    {
      label: 'Soll-Ist-Referenz',
      detail: hasSollProfile.value
        ? 'Rollenanforderung und adPersonam Soll-Profil sind als Fit-Referenz verfuegbar.'
        : 'Ohne Soll-Profil bleibt die Rollenfit-Aussage nur eingeschraenkt belastbar.',
      status: hasSollProfile.value ? 'ready' : 'blocked',
    },
    {
      label: 'Dokumentenreview',
      detail: documentsReviewed.value
        ? 'Hochgeladene Unterlagen und Erkennung wurden fuer die Synthese bestaetigt.'
        : 'Nach dem Upload die Dokumentenlage im Assessment-Bereich bestaetigen.',
      status: documentsReviewed.value ? 'ready' : uploadedFileCount.value ? 'warning' : 'neutral',
    },
    {
      label: 'Interpretationsreview',
      detail: interpretationReviewed.value
        ? 'Red Flags, offene Fragen und integrierte Interpretation wurden fachlich geprueft.'
        : 'Vor dem Client-Report fachliche Plausibilisierung der Synthese abschliessen.',
      status: interpretationReviewed.value ? 'ready' : 'warning',
    },
    {
      label: 'Background-Check getrennt',
      detail: researchBrief.targetName.trim()
        ? 'Research-Ziel ist benannt; Background-Check bleibt als separater Bericht gefuehrt.'
        : 'Search-Prompt ist vorbereitet; konkrete Person erst im separaten Research-Schritt eintragen.',
      status: researchBrief.targetName.trim() ? 'ready' : 'neutral',
    },
    {
      label: 'Exportfreigabe',
      detail: exportApprovalReady.value
        ? 'Review-Notiz, Anonymisierung, Interpretation und Empfehlung sind freigegeben.'
        : 'Export bleibt gesperrt, bis alle Freigabefelder im Report-Bereich erfuellt sind.',
      status: exportApprovalReady.value ? 'ready' : 'warning',
    },
  ]
})

const documentWorkflowSteps = computed<DocumentWorkflowStep[]>(() => {
  return [
    {
      number: '01',
      title: 'Dokumente hochladen',
      detail: missingRequiredUploads.value.length
        ? `${missingRequiredUploads.value.length} Pflichtslot(s) offen.`
        : 'Pflichtprofile sind vorhanden.',
      status: missingRequiredUploads.value.length ? 'blocked' : 'ready',
    },
    {
      number: '02',
      title: 'Erkennung pruefen',
      detail: backendDetectedInstruments.value.length
        ? `${backendDetectedInstruments.value.length} Instrumente erkannt.`
        : 'Erkennung startet nach Backend-Synchronisation.',
      status: backendDetectedInstruments.value.length ? 'ready' : uploadedFileCount.value ? 'warning' : 'neutral',
    },
    {
      number: '03',
      title: 'Qualitaet bestaetigen',
      detail: documentsReviewed.value
        ? 'Dokumentenlage und Erkennung wurden bestaetigt.'
        : 'Review der Dokumentenlage noch offen.',
      status: documentsReviewed.value ? 'ready' : uploadedFileCount.value ? 'warning' : 'neutral',
    },
    {
      number: '04',
      title: 'Bericht generieren',
      detail: reportGenerated.value
        ? 'Berichtsvorschau liegt vor.'
        : 'Generator ist bereit, sobald Pflichtprofile vollstaendig sind.',
      status: reportGenerated.value ? 'ready' : missingRequiredUploads.value.length ? 'blocked' : 'warning',
    },
  ]
})

const researchCoverageItems = computed<ResearchCoverageItem[]>(() => {
  return [
    {
      label: 'Research-Ziel',
      detail: researchBrief.targetName.trim()
        ? 'Person und Kontext sind fuer den nicht-anonymen Research-Schritt benannt.'
        : 'Konkreten Namen erst im getrennten Background-Check erfassen.',
      status: researchBrief.targetName.trim() ? 'ready' : 'warning',
    },
    {
      label: 'Quellenkategorien',
      detail: 'Company, Profil, Register, News, Publikationen, Reputation und Kontext sind im Prompt abgedeckt.',
      status: 'ready',
    },
    {
      label: 'Fakten/Inferenz-Trennung',
      detail: 'Der Prompt verlangt Trennung von Fakten, Meinungen, Inferenz und Hypothesen.',
      status: 'ready',
    },
    {
      label: 'Offene Fragen',
      detail: researchBrief.question.trim()
        ? 'Research-Frage ist formuliert und kann in Interviewfragen uebersetzt werden.'
        : 'Research-Frage fehlt noch.',
      status: researchBrief.question.trim() ? 'ready' : 'blocked',
    },
  ]
})

const reportQualityItems = computed<ReportQualityItem[]>(() => {
  return [
    {
      label: 'Berichtstyp gesetzt',
      detail: `${selectedReportTypeOption.value.title} fuer ${selectedReportTypeOption.value.audience}.`,
      status: 'ready',
    },
    {
      label: 'Berichtsvorschau',
      detail: reportGenerated.value
        ? `Erstellt am ${reportGeneratedAt.value}.`
        : 'Noch nicht aus Dokumenten generiert.',
      status: reportGenerated.value ? 'ready' : 'warning',
    },
    {
      label: 'Kapitelstruktur',
      detail: `${reportChapters.filter(chapter => chapter.state === 'befuellt').length}/${reportChapters.length} Kapitel sind befuellt.`,
      status: reportChapters.every(chapter => chapter.state === 'befuellt') ? 'ready' : 'warning',
    },
    {
      label: 'Review-Freigaben',
      detail: exportApprovalReady.value
        ? 'Anonymisierung, Interpretation, Empfehlung und Review-Notiz sind freigegeben.'
        : 'Mindestens eine Review-Bedingung ist noch offen.',
      status: exportApprovalReady.value ? 'ready' : 'blocked',
    },
    {
      label: 'Exportformat',
      detail: finalFormatReady.value
        ? `${selectedExportFormat.value.toUpperCase()} ist fuer diesen Stand moeglich.`
        : 'PDF/DOCX erst bei ausreichender Datenbasis; HTML als Reviewfassung nutzen.',
      status: finalFormatReady.value ? 'ready' : 'warning',
    },
  ]
})

const feedbackGuideCards = computed<FeedbackGuideCard[]>(() => {
  return [
    {
      title: 'Auftraggeber-Gespraech',
      audience: 'CHRO / CEO / Hiring Committee',
      body: reportClientFeedbackGuide.value,
      checkpoints: [
        `Empfehlung: ${reportRecommendation.value}`,
        `Red Flags priorisieren: ${reportRedFlags.value.length}`,
        `Offene Fragen klaeren: ${reportOpenQuestions.value.length}`,
      ],
    },
    {
      title: 'Feedback an assessierte Person',
      audience: 'Talent / Kandidatin / Coachee',
      body: reportAssessedFeedbackGuide.value,
      checkpoints: [
        'Staerken zuerst konkret spiegeln',
        'Entwicklungsfeld als steuerbaren Hebel formulieren',
        'Naechsten Entwicklungsschritt messbar vereinbaren',
      ],
    },
  ]
})

const executiveHeadline = computed(() => {
  return buildExecutiveHeadline(selectedReportType.value, recommendation.value)
})

const reportLeadText = computed(() => {
  return buildReportLeadText(selectedReportType.value, caseMeta.subjectKey, caseMeta.role)
})

const backendCaseLabel = computed(() => {
  return backendCaseId.value ? `Backend Case #${backendCaseId.value}` : 'Noch nicht im Backend gespeichert'
})

const reportExecutiveHeadline = computed(() => {
  return backendExecutiveHeadline.value || executiveHeadline.value
})

const reportExecutiveLead = computed(() => {
  return backendExecutiveSummary.value || reportLeadText.value
})

const reportMetrics = computed(() => {
  return backendKeyMetrics.value.length ? backendKeyMetrics.value : metrics
})

const reportSynthesisBlocks = computed(() => {
  return backendSynthesisBlocks.value.length ? backendSynthesisBlocks.value : synthesisBlocks
})

const reportRecommendation = computed(() => {
  return backendRecommendation.value || recommendation.value
})

const reportCompetencyFindings = computed(() => {
  return backendCompetencies.value.length ? backendCompetencies.value : competencyFindings
})

const reportRedFlags = computed(() => {
  return backendRedFlags.value.length
    ? backendRedFlags.value
    : ['Sichtbarkeit und Mobilisierungswirkung muessen im Interview gezielt validiert werden.']
})

const reportOpenQuestions = computed(() => {
  return backendOpenQuestions.value.length
    ? backendOpenQuestions.value
    : ['Wie erzeugt die Person Akzeptanz bei kritischen Stakeholdern unter Zeitdruck?']
})

const reportDevelopmentSupport = computed(() => {
  return backendDevelopmentSupport.value.length
    ? backendDevelopmentSupport.value
    : ['Fuehrungspraesenz', 'Konfrontationsfaehigkeit', 'Stakeholder-Mobilisierung']
})

const reportClientFeedbackGuide = computed(() => {
  return backendClientFeedbackGuide.value
    || `Die Empfehlung lautet ${reportRecommendation.value}. Kritische Punkte werden anhand der Red Flags und offenen Fragen strukturiert besprochen.`
})

const reportAssessedFeedbackGuide = computed(() => {
  return backendAssessedFeedbackGuide.value
    || 'Entwicklungsfeld: Mobilisierungswirkung muss gezielt aufgebaut werden. Die analytische Substanz bildet eine starke Basis fuer diesen Entwicklungsschritt.'
})

const exportApprovalReady = computed(() => {
  return finalApproved.value
    && anonymizedConfirmed.value
    && interpretationReviewed.value
    && exportReviewedBy.value.trim().length > 0
    && exportReviewNote.value.trim().length > 0
})

const finalFormatReady = computed(() => {
  return selectedExportFormat.value === 'html'
    || backendDraftReadiness.value === ''
    || backendDraftReadiness.value === 'ready_for_review'
})

const levelClass = (level: string) => {
  return level.toLowerCase().replaceAll(' ', '-').replace('ä', 'ae')
}

const exportReport = async () => {
  if (!exportApprovalReady.value || !finalFormatReady.value) {
    return
  }

  backendExportStatus.value = ''
  backendExportError.value = ''

  if (!backendCaseId.value) {
    window.print()
    return
  }

  try {
    backendBusy.value = true
    const response = await $fetch<BackendExportResponse>(`/api/v1/cases/${backendCaseId.value}/assessment/exports`, {
      method: 'POST',
      body: {
        final_approved: true,
        reviewed_by: exportReviewedBy.value,
        review_note: exportReviewNote.value,
        anonymized_confirmed: true,
        interpretation_reviewed: true,
        format: selectedExportFormat.value,
      },
    })

    backendExportDownloadUrl.value = response.data.download_url
    backendExportStatus.value = `Backend-Export erstellt: ${response.data.file_name}`
    window.open(response.data.download_url, '_blank', 'noopener,noreferrer')
  }
  catch {
    backendExportError.value = 'Backend-Export konnte nicht erstellt werden. Der lokale PDF-Dialog wird geoeffnet.'
    window.print()
  }
  finally {
    backendBusy.value = false
  }
}

const markLocalReportGenerated = () => {
  reportGenerated.value = true
  reportGeneratedAt.value = new Intl.DateTimeFormat('de-CH', {
    dateStyle: 'short',
    timeStyle: 'short',
  }).format(new Date())

  reportChapters.forEach((chapter) => {
    if (['03', '04', '05', '06', '07', '08', '09'].includes(chapter.number)) {
      chapter.state = 'befuellt'
    }
  })

  activeWorkspace.value = 'reports'
  finalApproved.value = false
}

interface BackendCaseResponse {
  data: {
    id: number
  }
}

interface BackendDraftResponse {
  data: {
    readiness: string
    final_export_allowed: boolean
    readiness_checklist: ReadinessCheck[]
    detected_instruments: string[]
    missing_inputs: string[]
    sections: Array<{
      content?: {
        headline?: string
        summary?: string
        key_metrics?: Metric[]
        synthesis_blocks?: SynthesisBlock[]
        normalized_profiles?: Array<{
          instrument: string
        }>
        recommendation?: string
        competencies?: CompetencyFinding[]
        consistency_checks?: string[]
        red_flags?: string[]
        open_questions?: string[]
        development_support?: string[]
        feedback_guides?: {
          client?: string
          assessed_person?: string
        }
      }
    }>
  }
}

interface BackendExportResponse {
  data: {
    id: number
    file_name: string
    download_url: string
  }
}

const saveCaseToBackend = async () => {
  backendBusy.value = true
  backendSyncStatus.value = ''
  backendSyncError.value = ''

  try {
    const response = await $fetch<BackendCaseResponse>('/api/v1/cases', {
      method: 'POST',
      body: buildCasePayload(caseMeta, selectedBranding.value, selectedReportType.value),
    })

    backendCaseId.value = response.data.id
    backendSyncStatus.value = `Case gespeichert (${backendCaseLabel.value}).`
  }
  catch {
    backendSyncError.value = 'Case konnte nicht im Backend gespeichert werden. Laeuft Laravel auf Port 8000?'
  }
  finally {
    backendBusy.value = false
  }
}

const syncAssessmentInputsToBackend = async () => {
  if (!backendCaseId.value) {
    await saveCaseToBackend()
  }

  if (!backendCaseId.value) {
    return
  }

  backendBusy.value = true
  backendSyncStatus.value = ''
  backendSyncError.value = ''

  try {
    const payloads = buildAssessmentInputPayloads(rawInputs)
    const filePayloads = uploadSlots.flatMap((slot) => {
      return (uploadFilesBySlot[slot.id] ?? []).map(file => ({
        kind: slot.id === 'certificates' ? 'certificate' : slot.id,
        file,
      }))
    })

    for (const payload of payloads) {
      await $fetch(`/api/v1/cases/${backendCaseId.value}/assessment-inputs`, {
        method: 'POST',
        body: payload,
      })
    }

    for (const payload of filePayloads) {
      const formData = new FormData()
      formData.append('kind', payload.kind)
      formData.append('file', payload.file)

      await $fetch(`/api/v1/cases/${backendCaseId.value}/assessment-inputs`, {
        method: 'POST',
        body: formData,
      })
    }

    backendUploadSummary.value = `${payloads.length} Texte und ${filePayloads.length} Dateien im Backend gespeichert.`
    backendSyncStatus.value = backendUploadSummary.value
  }
  catch {
    backendSyncError.value = 'Assessment-Eingaben konnten nicht vollstaendig gespeichert werden.'
  }
  finally {
    backendBusy.value = false
  }
}

const generateReportFromDocuments = async () => {
  await syncAssessmentInputsToBackend()

  if (backendCaseId.value) {
    try {
      backendBusy.value = true
      const response = await $fetch<BackendDraftResponse>(`/api/v1/cases/${backendCaseId.value}/assessment/generate`, {
        method: 'POST',
      })

      backendDraftReadiness.value = response.data.readiness
      backendFinalExportAllowed.value = response.data.final_export_allowed
      backendReadinessChecklist.value = response.data.readiness_checklist
      backendDetectedInstruments.value = response.data.detected_instruments
      backendMissingInputs.value = response.data.missing_inputs
      backendNormalizedProfiles.value = response.data.sections
        .flatMap(section => section.content?.normalized_profiles ?? [])
        .map(profile => profile.instrument)
      const overviewSection = response.data.sections.find(section => section.content?.headline)
      backendExecutiveHeadline.value = overviewSection?.content?.headline ?? ''
      backendExecutiveSummary.value = overviewSection?.content?.summary ?? ''
      backendKeyMetrics.value = overviewSection?.content?.key_metrics ?? []
      backendSynthesisBlocks.value = overviewSection?.content?.synthesis_blocks ?? []
      const intelligenceSection = response.data.sections.find(section => section.content?.competencies)
      backendRecommendation.value = intelligenceSection?.content?.recommendation ?? ''
      backendCompetencies.value = intelligenceSection?.content?.competencies ?? []
      backendConsistencyChecks.value = intelligenceSection?.content?.consistency_checks ?? []
      backendRedFlags.value = intelligenceSection?.content?.red_flags ?? []
      backendOpenQuestions.value = intelligenceSection?.content?.open_questions ?? []
      backendDevelopmentSupport.value = intelligenceSection?.content?.development_support ?? []
      backendClientFeedbackGuide.value = intelligenceSection?.content?.feedback_guides?.client ?? ''
      backendAssessedFeedbackGuide.value = intelligenceSection?.content?.feedback_guides?.assessed_person ?? ''
      backendSyncStatus.value = `Backend-Draft erstellt: ${response.data.readiness}.`
    }
    catch {
      backendSyncError.value = 'Backend-Draft konnte nicht erzeugt werden. Die lokale Vorschau wird trotzdem aktualisiert.'
    }
    finally {
      backendBusy.value = false
    }
  }

  markLocalReportGenerated()
}

const compiledResearchPrompt = computed(() => {
  return researchBrief.prompt
    .replaceAll('{{person_or_candidate}}', researchBrief.targetName || researchBrief.subject)
    .replaceAll('{{organization}}', researchBrief.organization || caseMeta.organization)
    .replaceAll('{{role_context}}', researchBrief.role || caseMeta.role)
})

const copyResearchPrompt = async () => {
  await navigator.clipboard.writeText(compiledResearchPrompt.value)
  promptCopied.value = true
  window.setTimeout(() => {
    promptCopied.value = false
  }, 1800)
}

const uploadSlotFiles = (slot: UploadSlot, event: Event) => {
  const input = event.target as HTMLInputElement
  const selectedFiles = Array.from(input.files ?? [])
  const existingFiles = uploadFilesBySlot[slot.id] ?? []
  const mergedFiles = [...existingFiles]

  selectedFiles.forEach((file) => {
    if (!mergedFiles.some(existing => existing.name === file.name && existing.size === file.size)) {
      mergedFiles.push(file)
    }
  })

  uploadFilesBySlot[slot.id] = mergedFiles
  slot.files = mergedFiles.map(file => file.name)
  documentsReviewed.value = false
}

const removeUploadFile = (slot: UploadSlot, fileName: string) => {
  uploadFilesBySlot[slot.id] = (uploadFilesBySlot[slot.id] ?? []).filter(file => file.name !== fileName)
  slot.files = slot.files.filter(name => name !== fileName)
  documentsReviewed.value = false
}

const confirmDocumentReview = () => {
  documentsReviewed.value = uploadedFileCount.value > 0
}

const anonymizationFileUpload = (event: Event) => {
  const input = event.target as HTMLInputElement
  const fileNames = Array.from(input.files ?? []).map(file => file.name)
  anonymizationFiles.splice(0, anonymizationFiles.length, ...Array.from(new Set([...anonymizationFiles, ...fileNames])))
}

const addAnonymizationEntity = () => {
  const nextId = anonymizationEntities.length
    ? Math.max(...anonymizationEntities.map(entity => entity.id)) + 1
    : 1

  anonymizationEntities.push({
    id: nextId,
    type: 'person',
    original: '',
    replacement: `P${String(nextId).padStart(3, '0')}`,
    note: '',
  })
}

const removeAnonymizationEntity = (entityId: number) => {
  const index = anonymizationEntities.findIndex(entity => entity.id === entityId)
  if (index >= 0) {
    anonymizationEntities.splice(index, 1)
  }
}

const prepareAnonymization = () => {
  anonymizationPrepared.value = true
  activeWorkspace.value = 'anonymize'
}

const downloadTextFile = (fileName: string, content: string, mimeType = 'text/plain;charset=utf-8') => {
  const blob = new Blob([content], { type: mimeType })
  const url = URL.createObjectURL(blob)
  const link = document.createElement('a')
  link.href = url
  link.download = fileName
  document.body.append(link)
  link.click()
  link.remove()
  URL.revokeObjectURL(url)
}

const downloadAnonymizedPreview = () => {
  downloadTextFile(
    `${safeFilePart(caseMeta.subjectKey)}-anonymisierte-vorschau.txt`,
    anonymizedPreview.value,
  )
}

const downloadAnonymizationKey = () => {
  downloadTextFile(
    `${safeFilePart(caseMeta.subjectKey)}-privater-anonymisierungsschluessel.md`,
    anonymizationKeyMarkdown.value,
    'text/markdown;charset=utf-8',
  )
}

const saveAnonymizationKeyToBackend = async () => {
  anonymizationBackendStatus.value = ''
  anonymizationBackendError.value = ''

  if (!backendCaseId.value) {
    await saveCaseToBackend()
  }

  if (!backendCaseId.value) {
    anonymizationBackendError.value = 'Kein Backend-Case vorhanden. Bitte Case zuerst sichern.'
    return
  }

  const entries = anonymizationEntities
    .filter(entity => entity.original.trim() && entity.replacement.trim())
    .map(entity => ({
      type: entity.type,
      original: entity.original,
      replacement: entity.replacement,
      note: entity.note,
    }))

  if (!entries.length) {
    anonymizationBackendError.value = 'Bitte mindestens einen vollstaendigen Schluessel-Eintrag erfassen.'
    return
  }

  try {
    backendBusy.value = true
    await $fetch(`/api/v1/cases/${backendCaseId.value}/anonymization-key`, {
      method: 'POST',
      body: { entries },
    })
    anonymizationBackendStatus.value = `${entries.length} Schluessel-Eintraege privat im Backend gespeichert.`
    anonymizationPrepared.value = true
  }
  catch {
    anonymizationBackendError.value = 'Anonymisierungsschluessel konnte nicht im Backend gespeichert werden.'
  }
  finally {
    backendBusy.value = false
  }
}

const downloadPrototypeState = () => {
  const state = buildPrototypeExportState({
    selectedBranding: selectedBranding.value,
    selectedReportType: selectedReportType.value,
    caseMeta,
    reportChapters,
  })

  downloadTextFile(
    `${safeFilePart(caseMeta.subjectKey)}-prototype-state.json`,
    JSON.stringify(state, null, 2),
    'application/json;charset=utf-8',
  )

  prototypeImportStatus.value = 'Lokaler Prototyp-Zustand exportiert.'
  prototypeImportError.value = ''
}

const importPrototypeState = (event: Event) => {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]

  prototypeImportStatus.value = ''
  prototypeImportError.value = ''

  if (!file) {
    return
  }

  const reader = new FileReader()

  reader.addEventListener('load', () => {
    try {
      const parsed = parsePrototypeExportState(JSON.parse(String(reader.result ?? '')))

      if (!parsed) {
        prototypeImportError.value = 'Diese Datei ist kein gueltiger Prototyp-Export.'
        return
      }

      selectedBranding.value = parsed.selectedBranding
      selectedReportType.value = parsed.selectedReportType
      caseMeta.title = parsed.caseMeta.title
      caseMeta.subjectKey = parsed.caseMeta.subjectKey
      caseMeta.role = parsed.caseMeta.role
      caseMeta.organization = parsed.caseMeta.organization
      reportChapters.splice(0, reportChapters.length, ...parsed.reportChapters)
      syncActiveProfileToCase()

      prototypeImportStatus.value = 'Prototyp-Zustand geladen. Private Schluessel und Originaltexte bleiben getrennt.'
      prototypeImportError.value = ''
    }
    catch {
      prototypeImportError.value = 'Die Datei konnte nicht gelesen werden.'
    }
    finally {
      input.value = ''
    }
  })

  reader.readAsText(file)
}

const renumberReportChapters = () => {
  reportChapters.forEach((chapter, index) => {
    chapter.number = String(index + 1).padStart(2, '0')
  })
}

const addReportChapter = () => {
  reportChapters.push({
    number: String(reportChapters.length + 1).padStart(2, '0'),
    title: 'Neues Berichtskapitel',
    purpose: 'Hier festlegen, welcher Inhalt spaeter durch Uploads, Recherche oder manuelle Redaktion befuellt wird.',
    state: 'vorbereitet',
  })
}

const removeReportChapter = (chapterIndex: number) => {
  if (reportChapters.length <= 3) {
    return
  }

  reportChapters.splice(chapterIndex, 1)
  renumberReportChapters()
}

const syncActiveProfileToCase = () => {
  const profile = activeProfile.value
  caseMeta.subjectKey = profile.subjectKey
  caseMeta.role = profile.role
  caseMeta.organization = profile.organization
}

const selectProfile = (profileId: string) => {
  activeProfileId.value = profileId
  syncActiveProfileToCase()
}

const createProfile = () => {
  const nextNumber = String(profileAccounts.length + 1).padStart(3, '0')
  const id = `P${nextNumber}`

  profileAccounts.push({
    id,
    label: `Profil ${nextNumber} - neuer Case`,
    subjectKey: `${id} / XY`,
    role: 'Neue Zielrolle',
    organization: `ORG${nextNumber} / Zielunternehmen`,
    status: 'Entwurf',
  })

  activeProfileId.value = id
  caseMeta.title = `Case ${nextNumber} - anonymisierte Potentialanalyse`
  syncActiveProfileToCase()
  finalApproved.value = false
  anonymizedConfirmed.value = false
  interpretationReviewed.value = false
  documentsReviewed.value = false
}

const updateCaseField = (field: keyof typeof caseMeta, value: string) => {
  caseMeta[field] = value
}

watch(
  () => [caseMeta.subjectKey, caseMeta.role, caseMeta.organization, caseMeta.title] as const,
  () => {
    const profile = activeProfile.value
    profile.subjectKey = caseMeta.subjectKey
    profile.role = caseMeta.role
    profile.organization = caseMeta.organization
    profile.label = `${profile.id} - ${caseMeta.role}`
  },
)
</script>

<template>
  <div class="app-shell">
    <NuxtRouteAnnouncer />
    <a class="skip-link" href="#main">Zum Inhalt springen</a>

    <WorkbenchHeader
      :quality-label="dataQuality.label"
      :quality-status="dataQuality.status"
    />

    <main id="main" class="workspace">
      <CaseSidebar
        :workspaces="workspaces"
        :active-workspace="activeWorkspace"
        :profile-accounts="profileAccounts"
        :active-profile-id="activeProfileId"
        :case-meta="caseMeta"
        :report-type-options="reportTypeOptions"
        :selected-report-type="selectedReportType"
        :selected-branding="selectedBranding"
        :branding-profiles="brandingProfiles"
        :quality-label="dataQuality.label"
        :quality-status="dataQuality.status"
        @select-workspace="activeWorkspace = $event"
        @select-profile="selectProfile"
        @create-profile="createProfile"
        @update-case-field="updateCaseField"
        @update-report-type="selectedReportType = $event"
        @update-branding="selectedBranding = $event"
      />

      <section class="content">
        <DashboardOverview
          :case-title="caseMeta.title"
          :subject-key="caseMeta.subjectKey"
          :role="caseMeta.role"
          :organization="caseMeta.organization"
          :quality-label="dataQuality.label"
          :quality-detail="dataQuality.detail"
          :quality-status="dataQuality.status"
          :kpis="dashboardKpis"
          :steps="dashboardSteps"
          :next-action="dashboardNextAction"
          :gates="dashboardGates"
          @select-workspace="activeWorkspace = $event"
          @generate-report="generateReportFromDocuments"
          @export-report="exportReport"
        />

        <section v-if="activeWorkspace === 'assessment'" class="workspace-section" aria-labelledby="assessment-heading">
          <div class="section-heading">
            <p class="eyebrow">Assessment Workspace</p>
            <h2 id="assessment-heading">Profile integrieren</h2>
            <p>
              Anonymisierte BIP-, Hogan- und adPersonam-Daten werden mit dem Soll-Profil und der Rolle verbunden.
            </p>
          </div>

          <div class="grid two">
            <section class="panel">
              <h3>Instrumente</h3>
              <div class="instrument-list">
                <article v-for="instrument in instruments" :key="instrument.name" class="instrument-row">
                  <div>
                    <strong>{{ instrument.name }}</strong>
                    <p>{{ instrument.summary }}</p>
                  </div>
                  <select v-model="instrument.status" :aria-label="`${instrument.name} Status`">
                    <option value="vorhanden">vorhanden</option>
                    <option value="fehlt">fehlt</option>
                  </select>
                </article>
              </div>
            </section>

            <section class="panel">
              <h3>Qualitaetsgate</h3>
              <p :class="['quality-box', dataQuality.status]">
                <strong>{{ dataQuality.label }}</strong>
                <span>{{ dataQuality.detail }}</span>
              </p>

              <label for="recommendation">Empfehlungsskala</label>
              <select id="recommendation" v-model="recommendation">
                <option>Ja</option>
                <option>Ja, aber</option>
                <option>Nein, ausser</option>
                <option>Nein</option>
              </select>

              <label class="checkbox-row">
                <input v-model="finalApproved" type="checkbox">
                Finale Empfehlung durch Dr. Roedter freigegeben
              </label>
            </section>
          </div>

          <DocumentIntakeWorkflow
            :steps="documentWorkflowSteps"
            :upload-slots="uploadSlots"
            :uploaded-file-count="uploadedFileCount"
            :missing-required-labels="missingRequiredUploadLabels"
            :report-title="selectedReportTypeOption.title"
            :report-audience="selectedReportTypeOption.audience"
            :backend-busy="backendBusy"
            :backend-case-label="backendCaseLabel"
            :backend-sync-status="backendSyncStatus"
            :backend-upload-summary="backendUploadSummary"
            :backend-sync-error="backendSyncError"
            :backend-draft-readiness="backendDraftReadiness"
            :backend-detected-instruments="backendDetectedInstruments"
            :backend-normalized-profiles="backendNormalizedProfiles"
            :backend-recommendation="backendRecommendation"
            :backend-red-flags="backendRedFlags"
            :backend-open-questions="backendOpenQuestions"
            :backend-missing-inputs="backendMissingInputs"
            :backend-readiness-checklist="backendReadinessChecklist"
            :documents-reviewed="documentsReviewed"
            @upload-files="uploadSlotFiles"
            @remove-upload-file="removeUploadFile"
            @save-case="saveCaseToBackend"
            @generate-report="generateReportFromDocuments"
            @confirm-review="confirmDocumentReview"
          />

          <section class="panel">
            <h3>Anonymisierte Eingaben</h3>
            <p class="hint">
              Diese Felder bilden den spaeteren Upload-/Parser-Schritt ab. Im Prototyp kannst du anonymisierte Textauszuege direkt einfuegen.
            </p>
            <div class="input-grid">
              <div>
                <label for="role-profile">Soll-/Jobprofil</label>
                <textarea id="role-profile" v-model="rawInputs.roleProfile" rows="5" />
              </div>
              <div>
                <label for="adpersonam-soll">adPersonam Soll-Profil</label>
                <textarea id="adpersonam-soll" v-model="rawInputs.adPersonamSoll" rows="5" />
              </div>
              <div>
                <label for="adpersonam-ist">adPersonam Ist-Profil</label>
                <textarea id="adpersonam-ist" v-model="rawInputs.adPersonamIst" rows="5" />
              </div>
              <div>
                <label for="hogan-input">Hogan</label>
                <textarea id="hogan-input" v-model="rawInputs.hogan" rows="5" />
              </div>
              <div>
                <label for="bip-input">BIP</label>
                <textarea id="bip-input" v-model="rawInputs.bip" rows="5" />
              </div>
            </div>
          </section>

          <section class="panel">
            <h3>adPersonam Soll/Ist</h3>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>Kompetenz / Bereich</th>
                    <th>Soll</th>
                    <th>Ist</th>
                    <th>Delta</th>
                    <th>Beurteilung</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="row in adPersonamRows" :key="row.area">
                    <td>{{ row.area }}</td>
                    <td>{{ row.soll }}%</td>
                    <td>{{ row.ist }}%</td>
                    <td>{{ row.ist - row.soll > 0 ? '+' : '' }}{{ row.ist - row.soll }}%</td>
                    <td>{{ adPersonamJudgement(row) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>
        </section>

        <section v-if="activeWorkspace === 'anonymize'" class="workspace-section" aria-labelledby="anonymize-heading">
          <div class="section-heading">
            <p class="eyebrow">Anonymisierung</p>
            <h2 id="anonymize-heading">PDFs und Word-Dokumente vorbereiten</h2>
            <p>
              Dieser Workflow trennt Originaldaten vom Arbeitsbericht. Im Prototyp werden Dateien lokal vorgemerkt und Textstellen per Schluessel ersetzt; echte PDF-/DOCX-Ausgabe folgt im Backend.
            </p>
          </div>

          <div class="grid two">
            <section class="panel">
              <h3>1. Dokumente hochladen</h3>
              <p class="hint">
                Nutze hier nur Test- oder bereits freigegebene Dokumente. Echtdaten erst nach Backend, Zugriffsschutz und Loeschkonzept.
              </p>
              <label for="anonymization-upload" class="file-button">
                PDF/Word auswaehlen
              </label>
              <input
                id="anonymization-upload"
                type="file"
                accept=".pdf,.doc,.docx"
                multiple
                class="file-input"
                @change="anonymizationFileUpload"
              >
              <ul v-if="anonymizationFiles.length" class="file-list anonymization-files">
                <li v-for="fileName in anonymizationFiles" :key="fileName">
                  <span>{{ fileName }}</span>
                  <span>vorgemerkt</span>
                </li>
              </ul>
            </section>

            <section class="panel">
              <h3>2. Datenschutz-Check</h3>
              <div class="check-grid compact-checks">
                <div>
                  <strong>Zweck</strong>
                  <p>Assessment-, Trainings- oder Case-Material klar festlegen.</p>
                </div>
                <div>
                  <strong>Schluessel</strong>
                  <p>Originalnamen getrennt in `private/` aufbewahren.</p>
                </div>
                <div>
                  <strong>Freigabe</strong>
                  <p>Vor Weiterverarbeitung menschlich pruefen.</p>
                </div>
              </div>
            </section>
          </div>

          <section class="panel">
            <div class="prompt-header">
              <div>
                <h3>3. Anonymisierungsschluessel</h3>
                <p class="hint">
                  Originalbegriffe werden durch stabile Platzhalter ersetzt. Diese Tabelle entspricht der spaeteren privaten Schluesseldatei.
                </p>
              </div>
              <button type="button" class="secondary-action inline" @click="addAnonymizationEntity">
                Eintrag hinzufuegen
              </button>
            </div>

            <div class="anonymization-table">
              <article v-for="entity in anonymizationEntities" :key="entity.id" class="anonymization-row">
                <div>
                  <label :for="`entity-type-${entity.id}`">Typ</label>
                  <select :id="`entity-type-${entity.id}`" v-model="entity.type">
                    <option value="person">Person</option>
                    <option value="organization">Organisation</option>
                    <option value="role">Rolle</option>
                    <option value="location">Ort</option>
                    <option value="date">Datum</option>
                    <option value="other">Sonstiges</option>
                  </select>
                </div>
                <div>
                  <label :for="`entity-original-${entity.id}`">Original</label>
                  <input :id="`entity-original-${entity.id}`" v-model="entity.original" type="text">
                </div>
                <div>
                  <label :for="`entity-replacement-${entity.id}`">Platzhalter</label>
                  <input :id="`entity-replacement-${entity.id}`" v-model="entity.replacement" type="text">
                </div>
                <div>
                  <label :for="`entity-note-${entity.id}`">Notiz</label>
                  <input :id="`entity-note-${entity.id}`" v-model="entity.note" type="text">
                </div>
                <button type="button" class="remove-button" @click="removeAnonymizationEntity(entity.id)">
                  Entfernen
                </button>
              </article>
            </div>
          </section>

          <section class="panel">
            <div class="prompt-header">
              <div>
                <h3>4. Vorschau pruefen</h3>
                <p class="hint">
                  Im Prototyp fuegst du hier Text aus dem Dokument ein. Spaeter liest der Parser PDF/DOCX automatisch aus.
                </p>
              </div>
              <button type="button" class="primary-action" @click="prepareAnonymization">
                Anonymisierung vorbereiten
              </button>
            </div>

            <div class="grid two">
              <div>
                <label for="anonymization-source">Originaltext / Auszug</label>
                <textarea id="anonymization-source" v-model="anonymizationSourceText" rows="10" />
              </div>
              <div>
                <label for="anonymization-preview">Anonymisierte Vorschau</label>
                <textarea id="anonymization-preview" :value="anonymizedPreview" rows="10" readonly />
              </div>
            </div>

            <p :class="['quality-box', anonymizationPrepared ? 'ready' : 'warning']">
              <strong>{{ anonymizationPrepared ? 'Anonymisierung vorbereitet' : 'Noch nicht final vorbereitet' }}</strong>
              <span>
                {{ anonymizationPrepared
                  ? 'Vorschau und Schluessel sind bereit fuer manuelle Pruefung.'
                  : 'Bitte Dokumente, Schluessel und Vorschau pruefen.' }}
              </span>
            </p>

            <div class="anonymization-downloads">
              <div>
                <p class="eyebrow">Export</p>
                <h3>Anonymisierte Arbeitsdateien sichern</h3>
                <p>
                  Die anonymisierte Vorschau und der private Schluessel werden getrennt heruntergeladen.
                  Den privaten Schluessel nicht mit dem anonymisierten Bericht teilen.
                </p>
              </div>
              <div class="download-button-group">
                <button type="button" class="primary-action" :disabled="backendBusy" @click="saveAnonymizationKeyToBackend">
                  Schluessel privat im Backend sichern
                </button>
                <button type="button" class="primary-action" @click="downloadAnonymizedPreview">
                  Vorschau herunterladen
                </button>
                <button type="button" class="secondary-action inline" @click="downloadAnonymizationKey">
                  Privaten Schluessel sichern
                </button>
              </div>
            </div>
            <p v-if="anonymizationBackendStatus" class="success-message">{{ anonymizationBackendStatus }}</p>
            <p v-if="anonymizationBackendError" class="error-message">{{ anonymizationBackendError }}</p>
          </section>
        </section>

        <section v-if="activeWorkspace === 'research'" class="workspace-section" aria-labelledby="research-heading">
          <div class="section-heading">
            <p class="eyebrow">Background-Check Workspace</p>
            <h2 id="research-heading">Quellen und Red Flags strukturieren</h2>
            <p>
              Der Research-Bereich bleibt getrennt vom anonymisierten Assessment. Vollautomatische Suche kann spaeter als Provider ergänzt werden.
            </p>
          </div>

          <ResearchWorkflowPanel
            :coverage-items="researchCoverageItems"
            :sources="researchSources"
            :prompt-copied="promptCopied"
            :compiled-prompt="compiledResearchPrompt"
            @copy-prompt="copyResearchPrompt"
          />

          <div class="grid two">
            <section class="panel">
              <h3>Research Brief</h3>
              <label for="research-person">Person / Schluessel</label>
              <input id="research-person" v-model="researchBrief.subject" type="text">

              <label for="research-name">Name fuer Background-Check</label>
              <input id="research-name" v-model="researchBrief.targetName" type="text" placeholder="Nur im nicht-anonymen Research-Schritt verwenden">

              <label for="research-org">Organisation</label>
              <input id="research-org" v-model="researchBrief.organization" type="text">

              <label for="research-role">Rolle / Kontext</label>
              <input id="research-role" v-model="researchBrief.role" type="text">

              <label for="research-question">Fragestellung</label>
              <textarea id="research-question" v-model="researchBrief.question" rows="5" />
            </section>

            <section class="panel">
              <h3>Prompt redigieren</h3>
              <p class="hint">
                Die Vorlage kann je Mandat angepasst werden. Der finale Prompt oben setzt Person, Organisation und Rollenkontext automatisch ein.
              </p>
              <label for="research-prompt">Prompt-Vorlage</label>
              <textarea id="research-prompt" v-model="researchBrief.prompt" rows="18" />
            </section>
          </div>

          <section class="panel background-output-map">
            <p class="eyebrow">Background-Check Output</p>
            <h3>Separater Report-Aufbau</h3>
            <div class="check-grid">
              <article>
                <strong>Executive Summary</strong>
                <p>Quellenbasierte Lageeinschaetzung mit Entscheidungsrelevanz fuer CHRO/CEO.</p>
              </article>
              <article>
                <strong>Source Coverage</strong>
                <p>Nachweis, welche Quellenkategorien durchsucht wurden und welche Luecken bleiben.</p>
              </article>
              <article>
                <strong>Red Flags</strong>
                <p>Diskrepanzen, Rollenwechsel, Reputationsrisiken und offene Pruefpunkte separat markiert.</p>
              </article>
              <article>
                <strong>Gespraechsfragen</strong>
                <p>Offene Punkte werden in konkrete Assessment-, Referenz- und Stakeholderfragen uebersetzt.</p>
              </article>
            </div>
          </section>
        </section>

        <section v-if="activeWorkspace === 'reports'" class="workspace-section" aria-labelledby="reports-heading">
          <div class="section-heading">
            <p class="eyebrow">Reports & Feedback</p>
            <h2 id="reports-heading">Berichtsvorschau</h2>
            <p>
              Die Vorschau folgt der Zielbericht-Logik: Management Summary zuerst, danach Befunde, Fazit, Entwicklung und Anhang.
            </p>
          </div>

          <section class="panel report-type-panel">
            <div>
              <p class="eyebrow">Berichtstyp</p>
              <h3>{{ selectedReportTypeOption.title }}</h3>
              <p>{{ selectedReportTypeOption.description }}</p>
              <small>Zielgruppe: {{ selectedReportTypeOption.audience }}</small>
            </div>
            <select v-model="selectedReportType" aria-label="Berichtstyp waehlen">
              <option
                v-for="option in reportTypeOptions"
                :key="option.id"
                :value="option.id"
              >
                {{ option.label }}
              </option>
            </select>
          </section>

          <section class="panel generation-status">
            <div>
              <p class="eyebrow">Dokumentengenerator</p>
              <h3>{{ reportGenerated ? 'Berichtsvorschau erstellt' : 'Noch nicht aus Dokumenten erstellt' }}</h3>
              <p>
                {{ reportGenerated
                  ? `Letzte Erstellung: ${reportGeneratedAt}. Bitte pruefen, redigieren und final freigeben.`
                  : 'Klicke im Assessment-Bereich auf "Bericht erstellen", nachdem die relevanten Dokumente hochgeladen sind.' }}
              </p>
            </div>
            <button type="button" class="primary-action" @click="generateReportFromDocuments">
              Bericht erneut erstellen
            </button>
          </section>

          <section class="panel compact backend-status" aria-live="polite">
            <p class="eyebrow">Backend</p>
            <strong>{{ backendCaseLabel }}</strong>
            <span v-if="backendSyncStatus" class="success-message">{{ backendSyncStatus }}</span>
            <span v-if="backendUploadSummary">{{ backendUploadSummary }}</span>
            <span v-if="backendSyncError" class="error-message">{{ backendSyncError }}</span>
            <span v-if="backendDraftReadiness">
              Draft-Status: {{ backendDraftReadiness }}
            </span>
            <span v-if="backendDetectedInstruments.length">
              Erkannt: {{ backendDetectedInstruments.join(', ') }}
            </span>
            <span v-if="backendNormalizedProfiles.length">
              Normalisiert: {{ backendNormalizedProfiles.join(', ') }}
            </span>
            <span v-if="backendRecommendation">
              Empfehlung: {{ backendRecommendation }}
            </span>
            <span v-if="backendRedFlags.length">
              Red Flags: {{ backendRedFlags.length }}
            </span>
            <span v-if="backendOpenQuestions.length">
              Offene Fragen: {{ backendOpenQuestions.length }}
            </span>
            <span v-if="backendMissingInputs.length">
              Offen: {{ backendMissingInputs.join(', ') }}
            </span>
            <div v-if="backendReadinessChecklist.length" class="readiness-checklist">
              <article v-for="check in backendReadinessChecklist" :key="`report-${check.id}`" :class="['readiness-check', check.status]">
                <strong>{{ check.label }}</strong>
                <span>{{ check.status === 'fulfilled' ? 'erfuellt' : 'offen' }}</span>
                <small>{{ check.detail }}</small>
              </article>
            </div>
          </section>

          <ReportQualityPanel
            :items="reportQualityItems"
            :export-ready="exportApprovalReady"
            :final-format-ready="finalFormatReady"
            :backend-busy="backendBusy"
            :backend-case-id="backendCaseId"
            @export-report="exportReport"
          />

          <section class="panel report-builder">
            <div class="prompt-header">
              <div>
                <h3>Berichtseiten vorbereiten</h3>
                <p class="hint">
                  Diese Kapitel erscheinen im Inhaltsverzeichnis. Titel und Zweck koennen hier angepasst werden; die Inhalte werden spaeter aus Uploads, Recherche und Redaktion befuellt.
                </p>
              </div>
              <button type="button" class="secondary-action inline" @click="addReportChapter">
                Seite hinzufuegen
              </button>
            </div>

            <div class="chapter-editor-list">
              <article v-for="(chapter, chapterIndex) in reportChapters" :key="`${chapter.number}-${chapter.title}`" class="chapter-editor-row">
                <span class="chapter-number">{{ chapter.number }}</span>
                <div>
                  <label :for="`chapter-title-${chapter.number}`">Titel</label>
                  <input :id="`chapter-title-${chapter.number}`" v-model="chapter.title" type="text">
                </div>
                <div>
                  <label :for="`chapter-purpose-${chapter.number}`">Inhalt / Zweck</label>
                  <textarea :id="`chapter-purpose-${chapter.number}`" v-model="chapter.purpose" rows="2" />
                </div>
                <div>
                  <label :for="`chapter-state-${chapter.number}`">Status</label>
                  <select :id="`chapter-state-${chapter.number}`" v-model="chapter.state">
                    <option value="befuellt">befuellt</option>
                    <option value="vorbereitet">vorbereitet</option>
                  </select>
                  <button type="button" class="remove-button" @click="removeReportChapter(chapterIndex)">
                    Entfernen
                  </button>
                </div>
              </article>
            </div>
          </section>

          <FeedbackGuidesPanel :guides="feedbackGuideCards" />

          <section class="panel compact approval-panel">
            <p class="eyebrow">Freigabe</p>
            <h3>Finaler Review vor Export</h3>
            <label for="export-reviewed-by">Freigegeben durch</label>
            <input id="export-reviewed-by" v-model="exportReviewedBy" type="text">

            <label for="export-review-note">Review-Notiz</label>
            <textarea id="export-review-note" v-model="exportReviewNote" rows="3" />

            <label class="checkbox-row report-approval">
              <input v-model="anonymizedConfirmed" type="checkbox">
              Anonymisierte Datenbasis geprueft
            </label>
            <label class="checkbox-row report-approval">
              <input v-model="interpretationReviewed" type="checkbox">
              Interpretation, Red Flags und offene Fragen fachlich geprueft
            </label>
            <label class="checkbox-row report-approval">
              <input v-model="finalApproved" type="checkbox">
              Finale Empfehlung und Export freigegeben
            </label>
          </section>

          <label class="export-format-field" for="export-format">
            Exportformat
            <select id="export-format" v-model="selectedExportFormat">
              <option value="pdf">PDF</option>
              <option value="docx">Word / DOCX</option>
              <option value="html">HTML Review</option>
            </select>
          </label>

          <div class="report-actions">
            <button type="button" :disabled="!exportApprovalReady || !finalFormatReady || backendBusy" @click="exportReport">
              {{ backendCaseId ? 'Backend-Export erstellen' : 'PDF-Dialog oeffnen' }}
            </button>
            <span v-if="!exportApprovalReady" class="hint">
              Export ist gesperrt, bis Review-Notiz, Anonymisierung, Interpretation und finale Empfehlung freigegeben sind.
            </span>
            <span v-else-if="!finalFormatReady" class="hint">
              PDF/DOCX sind erst bei vollstaendiger Datenbasis moeglich. HTML kann als Reviewfassung genutzt werden.
            </span>
            <span v-else-if="backendCaseId" class="hint">
              Erstellt eine private HTML-Reportdatei im Backend und oeffnet den Download.
            </span>
            <span v-else class="hint">
              Im Druckdialog Ziel "Als PDF sichern" waehlen.
            </span>
          </div>

          <p v-if="backendExportStatus" class="success-message">
            {{ backendExportStatus }}
            <a v-if="backendExportDownloadUrl" :href="backendExportDownloadUrl" target="_blank" rel="noreferrer">Download erneut oeffnen</a>
          </p>
          <p v-if="backendExportError" class="error-message">{{ backendExportError }}</p>

          <section class="panel compact download-guide">
            <p class="eyebrow">Download</p>
            <ol>
              <li>Im Assessment-Bereich die finale Empfehlung freigeben.</li>
              <li>PDF, Word/DOCX oder HTML Review als Exportformat waehlen.</li>
              <li>Hier auf "Backend-Export erstellen" klicken, wenn ein Backend-Case vorhanden ist.</li>
            </ol>
          </section>

          <section class="panel compact prototype-state-panel">
            <p class="eyebrow">Lokale Demo-Sicherung</p>
            <h3>Prototyp-Zustand sichern</h3>
            <p class="hint">
              Exportiert Branding, Berichtstyp, Case-Daten und Inhaltsverzeichnis. Private Anonymisierungsschluessel, Originaltexte und Dokumentinhalte werden nicht gespeichert.
            </p>
            <div class="inline-actions">
              <button type="button" class="secondary-action inline" @click="downloadPrototypeState">
                Zustand exportieren
              </button>
              <label class="file-button inline" for="prototype-state-import">
                Zustand importieren
              </label>
              <input
                id="prototype-state-import"
                class="visually-hidden"
                type="file"
                accept="application/json,.json"
                @change="importPrototypeState"
              >
            </div>
            <p v-if="prototypeImportStatus" class="hint success-message">{{ prototypeImportStatus }}</p>
            <p v-if="prototypeImportError" class="hint error-message">{{ prototypeImportError }}</p>
          </section>

          <article class="report-preview" :data-branding="selectedBrandingProfile.id">
            <section class="report-cover" :style="{ '--brand-accent': selectedBrandingProfile.accent }">
              <div class="cover-brand">
                <img
                  v-if="selectedBrandingProfile.icon"
                  :src="selectedBrandingProfile.icon"
                  alt=""
                  class="cover-logo"
                >
                <div v-else class="cover-logo-placeholder">
                  {{ selectedBrandingProfile.name }}
                </div>
              </div>
              <div class="cover-content">
                <p class="eyebrow">{{ selectedBrandingProfile.name }}</p>
                <h2>{{ selectedReportTypeOption.title }}</h2>
                <p class="cover-subtitle">
                  Executive and Talent Assessment Intelligence
                </p>
              </div>
              <dl class="cover-meta">
                <div>
                  <dt>Case</dt>
                  <dd>{{ caseMeta.title }}</dd>
                </div>
                <div>
                  <dt>Profilschluessel</dt>
                  <dd>{{ caseMeta.subjectKey }}</dd>
                </div>
                <div>
                  <dt>Zielrolle</dt>
                  <dd>{{ caseMeta.role }}</dd>
                </div>
                <div>
                  <dt>Organisation</dt>
                  <dd>{{ caseMeta.organization }}</dd>
                </div>
              </dl>
              <footer class="cover-footer">
                <span>Vertraulich</span>
                <span>Vorlage fuer befuellten PDF-Bericht</span>
              </footer>
            </section>

            <section class="report-toc">
              <p class="eyebrow">Berichtsstruktur</p>
              <h2>Inhaltsverzeichnis</h2>
              <div class="toc-list">
                <article v-for="chapter in reportChapters" :key="chapter.number" class="toc-row">
                  <span>{{ chapter.number }}</span>
                  <div>
                    <strong>{{ chapter.title }}</strong>
                    <p>{{ chapter.purpose }}</p>
                  </div>
                  <em>{{ chapter.state === 'befuellt' ? 'befuellt' : 'bereit' }}</em>
                </article>
              </div>
            </section>

            <header class="report-header">
              <div>
                <p class="eyebrow">{{ selectedBrandingProfile.name }}</p>
                <h2>Management Summary & {{ selectedReportTypeOption.title }}</h2>
              </div>
              <img
                v-if="selectedBrandingProfile.icon"
                :src="selectedBrandingProfile.icon"
                alt=""
                class="report-logo"
              >
            </header>

            <section class="executive-band">
              <h3>{{ reportExecutiveHeadline }}</h3>
              <p>{{ reportExecutiveLead }}</p>
            </section>

            <section class="metrics" aria-label="Kennzahlen">
              <div v-for="metric in reportMetrics" :key="metric.label" class="metric-tile">
                <strong>{{ metric.value }}</strong>
                <span>{{ metric.label }}</span>
                <small>{{ metric.detail }}</small>
              </div>
            </section>

            <section class="synthesis-grid">
              <div v-for="block in reportSynthesisBlocks" :key="block.title" :class="['synthesis-block', block.tone]">
                <h3>{{ block.title }}</h3>
                <ul>
                  <li v-for="bullet in block.bullets" :key="bullet">{{ bullet }}</li>
                </ul>
              </div>
            </section>

            <section class="report-section">
              <p class="eyebrow">Kapitel 05</p>
              <h3>Methodik, Datenbasis und Upload-Status</h3>
              <div class="table-wrap">
                <table>
                  <thead>
                    <tr>
                      <th>Dokument / Quelle</th>
                      <th>Status</th>
                      <th>Dateien</th>
                      <th>Verwendung im Bericht</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="slot in uploadSlots" :key="slot.id">
                      <td>{{ slot.label }}</td>
                      <td>{{ slot.files.length ? 'vorhanden' : slot.required ? 'fehlt' : 'optional offen' }}</td>
                      <td>{{ slot.files.length ? slot.files.join(', ') : 'Noch nicht hochgeladen' }}</td>
                      <td>{{ slot.description }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>

            <section class="report-section">
              <p class="eyebrow">Kapitel 07</p>
              <h3>adPersonam Soll-Ist-Passung</h3>
              <div class="table-wrap">
                <table>
                  <thead>
                    <tr>
                      <th>Kompetenz / Bereich</th>
                      <th>Soll</th>
                      <th>Ist</th>
                      <th>Delta</th>
                      <th>Beurteilung</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="row in adPersonamRows" :key="`report-${row.area}`">
                      <td>{{ row.area }}</td>
                      <td>{{ row.soll }}%</td>
                      <td>{{ row.ist }}%</td>
                      <td>{{ row.ist - row.soll > 0 ? '+' : '' }}{{ row.ist - row.soll }}%</td>
                      <td>{{ adPersonamJudgement(row) }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>

            <section class="report-section">
              <p class="eyebrow">Kapitel 07</p>
              <h3>Integrierte Führungskompetenzen</h3>
              <div class="table-wrap">
                <table>
                  <thead>
                    <tr>
                      <th>Kompetenz</th>
                      <th>Anforderung</th>
                      <th>Befund</th>
                      <th>Niveau</th>
                      <th>Evidenzlage</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="finding in reportCompetencyFindings" :key="finding.competence">
                      <td>{{ finding.competence }}</td>
                      <td>{{ finding.requirement }}</td>
                      <td>{{ finding.finding }}</td>
                      <td>
                        <span :class="['level-pill', levelClass(finding.level)]">
                          {{ finding.level }}
                        </span>
                      </td>
                      <td>
                        {{ finding.evidence_sources?.join(', ') || 'offen' }} / {{ finding.confidence || 'offen' }}
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>

            <section class="report-section intelligence-section">
              <p class="eyebrow">Kapitel 08</p>
              <h3>Risiken, Red Flags und offene Fragen</h3>
              <div class="intelligence-grid">
                <article>
                  <h4>Vorlaeufige Empfehlung</h4>
                  <strong>{{ reportRecommendation }}</strong>
                  <p>Diese Empfehlung bleibt draft-basiert und muss vor Export durch Dr. Roedter freigegeben werden.</p>
                </article>
                <article>
                  <h4>Red Flags</h4>
                  <ul>
                    <li v-for="flag in reportRedFlags" :key="flag">{{ flag }}</li>
                  </ul>
                </article>
                <article>
                  <h4>Offene Fragen</h4>
                  <ul>
                    <li v-for="question in reportOpenQuestions" :key="question">{{ question }}</li>
                  </ul>
                </article>
                <article>
                  <h4>Konsistenzpruefung</h4>
                  <ul>
                    <li v-for="check in backendConsistencyChecks" :key="check">{{ check }}</li>
                    <li v-if="!backendConsistencyChecks.length">Keine prioritaeren Widersprueche zwischen den strukturierten Profilen erkannt.</li>
                  </ul>
                </article>
                <article>
                  <h4>Entwicklungsunterstuetzung</h4>
                  <ul>
                    <li v-for="support in reportDevelopmentSupport" :key="support">{{ support }}</li>
                  </ul>
                </article>
              </div>
            </section>

            <section class="report-section split">
              <div>
                <h3>Auftraggeber-Leitfaden</h3>
                <p>{{ reportClientFeedbackGuide }}</p>
              </div>
              <div>
                <h3>Feedback fuer die assessierte Person</h3>
                <p>{{ reportAssessedFeedbackGuide }}</p>
              </div>
            </section>

            <footer class="report-footer">
              <span>Vertraulich</span>
              <span>{{ caseMeta.subjectKey }}</span>
              <span>{{ selectedBrandingProfile.name }}</span>
            </footer>
          </article>
        </section>
      </section>
    </main>
  </div>
</template>

<style>
:root {
  --bg: #f7f5f0;
  --surface: #ffffff;
  --surface-2: #f0ede6;
  --ink: #1a1a18;
  --muted: #5f5f5f;
  --line: rgba(26, 26, 24, 0.14);
  --navy: #233e68;
  --brand: #2d2a7a;
  --stone: #c8bfb0;
  --green: #1f5d24;
  --blue-soft: #dce9f7;
  --green-soft: #e5f1df;
  --amber-soft: #fff1c8;
  --purple-soft: #f1eaf8;
  font-family: "IBM Plex Sans", Calibri, Arial, sans-serif;
  color: var(--ink);
  background: var(--bg);
}

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  background: var(--bg);
}

button,
input,
select,
textarea {
  font: inherit;
}

button,
select,
input,
textarea {
  border: 1px solid var(--line);
}

button:focus-visible,
select:focus-visible,
input:focus-visible,
textarea:focus-visible,
a:focus-visible {
  outline: 3px solid rgba(45, 42, 122, 0.35);
  outline-offset: 2px;
}

.skip-link {
  position: absolute;
  left: 16px;
  top: -80px;
  z-index: 100;
  background: var(--ink);
  color: white;
  padding: 10px 14px;
}

.skip-link:focus {
  top: 16px;
}

.app-shell {
  min-height: 100vh;
}

.topbar {
  position: sticky;
  top: 0;
  z-index: 40;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 24px;
  min-height: 88px;
  padding: 16px 28px;
  background: rgba(250, 249, 246, 0.96);
  border-bottom: 1px solid var(--line);
  backdrop-filter: blur(12px);
}

.brand-lockup {
  display: flex;
  align-items: center;
  gap: 16px;
}

.brand-icon {
  width: 56px;
  height: 56px;
  object-fit: contain;
}

.eyebrow {
  margin: 0 0 6px;
  color: var(--brand);
  font-size: 0.73rem;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
}

h1,
h2,
h3 {
  margin: 0;
  line-height: 1.15;
}

h1 {
  font-family: Georgia, "Times New Roman", serif;
  font-size: clamp(1.45rem, 2vw, 2.1rem);
  font-weight: 400;
}

h2 {
  font-family: Georgia, "Times New Roman", serif;
  font-size: 1.55rem;
  font-weight: 400;
}

h3 {
  font-size: 1rem;
  font-weight: 750;
}

.case-status {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  min-height: 40px;
  padding: 8px 12px;
  border: 1px solid var(--line);
  background: var(--surface);
  color: var(--muted);
}

.status-dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
}

.ready {
  background: #1f7a3a;
}

.warning {
  background: #b06a00;
}

.blocked {
  background: #9f1d1d;
}

.workspace {
  display: grid;
  grid-template-columns: minmax(260px, 340px) 1fr;
  gap: 22px;
  width: min(1600px, 100%);
  margin: 0 auto;
  padding: 24px;
}

.sidebar,
.content,
.workspace-section,
.grid,
.panel {
  min-width: 0;
}

.sidebar {
  display: grid;
  align-content: start;
  gap: 16px;
}

.content {
  display: grid;
  align-content: start;
  gap: 18px;
}

.dashboard-overview {
  display: grid;
  gap: 14px;
}

.dashboard-hero {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(260px, 360px);
  gap: 16px;
  align-items: stretch;
  padding: 20px;
  background: var(--surface);
  border: 1px solid var(--line);
}

.dashboard-hero h2 {
  color: var(--navy);
}

.case-facts {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 1px;
  margin: 18px 0 0;
  background: var(--line);
  border: 1px solid var(--line);
}

.case-facts div {
  min-width: 0;
  padding: 12px;
  background: #fff;
}

.case-facts dt {
  color: var(--muted);
  font-size: 0.76rem;
  font-weight: 800;
  letter-spacing: 0.07em;
  text-transform: uppercase;
}

.case-facts dd {
  margin: 6px 0 0;
  font-weight: 750;
  overflow-wrap: anywhere;
}

.quality-card {
  display: grid;
  gap: 8px;
  align-content: center;
  min-height: 150px;
  padding: 18px;
  border-left: 6px solid var(--line);
  background: var(--surface-2);
}

.quality-card span {
  color: var(--muted);
  font-size: 0.78rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.quality-card strong {
  font-size: 1.2rem;
}

.quality-card p {
  margin: 0;
  color: var(--muted);
  line-height: 1.45;
}

.quality-card.ready {
  border-left-color: #1f7a3a;
  background: #edf6ea;
}

.quality-card.warning {
  border-left-color: #b06a00;
  background: #fff6df;
}

.quality-card.blocked {
  border-left-color: #9f1d1d;
  background: #fbe8df;
}

.dashboard-kpis {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}

.dashboard-kpi {
  display: grid;
  gap: 7px;
  min-height: 130px;
  padding: 16px;
  background: var(--surface);
  border: 1px solid var(--line);
  border-top: 5px solid var(--line);
}

.dashboard-kpi.ready {
  border-top-color: #1f7a3a;
  background: #fbfffa;
}

.dashboard-kpi.warning {
  border-top-color: #b06a00;
}

.dashboard-kpi.blocked {
  border-top-color: #9f1d1d;
}

.dashboard-kpi.neutral {
  border-top-color: #233e68;
}

.dashboard-kpi span {
  color: var(--muted);
  font-size: 0.78rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.dashboard-kpi strong {
  color: var(--navy);
  font-size: 1.7rem;
}

.dashboard-kpi p {
  margin: 0;
  color: var(--muted);
  line-height: 1.4;
}

.workflow-strip {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 1px;
  background: var(--line);
  border: 1px solid var(--line);
}

.workflow-step {
  display: grid;
  gap: 6px;
  min-height: 106px;
  padding: 13px;
  color: var(--ink);
  background: #fff;
  border: 0;
  cursor: pointer;
  text-align: left;
}

.workflow-step.ready {
  background: #edf6ea;
}

.workflow-step.warning {
  background: #fff6df;
}

.workflow-step.blocked {
  background: #fbe8df;
}

.workflow-step.neutral {
  background: #f4f7fa;
}

.workflow-step span {
  font-weight: 850;
}

.workflow-step strong {
  width: fit-content;
  min-height: 25px;
  padding: 3px 8px;
  color: var(--navy);
  background: rgba(255, 255, 255, 0.75);
  font-size: 0.78rem;
}

.workflow-step small {
  color: var(--muted);
  line-height: 1.35;
}

.next-action-bar {
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto;
  gap: 18px;
  align-items: center;
  padding: 16px 18px;
  color: white;
  background: var(--navy);
}

.next-action-bar .eyebrow {
  color: #d6ecff;
}

.next-action-bar strong {
  display: block;
  overflow-wrap: anywhere;
}

.next-action-bar .primary-action {
  background: #fff;
  color: var(--navy);
  border-color: #fff;
}

.governance-gates {
  display: grid;
  gap: 14px;
  padding: 18px;
  background: var(--surface);
  border: 1px solid var(--line);
}

.governance-heading h3 {
  color: var(--navy);
}

.gate-list {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px;
}

.gate-item {
  display: grid;
  gap: 6px;
  min-height: 132px;
  padding: 13px;
  background: #fbfbfa;
  border: 1px solid var(--line);
  border-left: 5px solid var(--line);
}

.gate-item.ready {
  border-left-color: #1f7a3a;
}

.gate-item.warning {
  border-left-color: #b06a00;
}

.gate-item.blocked {
  border-left-color: #9f1d1d;
}

.gate-item.neutral {
  border-left-color: #233e68;
}

.gate-item span {
  width: fit-content;
  min-height: 24px;
  padding: 3px 8px;
  color: var(--navy);
  background: #f4f7fa;
  font-size: 0.76rem;
  font-weight: 850;
}

.gate-item.ready span {
  color: #155d20;
  background: #e0f0dc;
}

.gate-item.warning span {
  color: #8a5600;
  background: #fff0c9;
}

.gate-item.blocked span {
  color: #9b1200;
  background: #fbe1d0;
}

.gate-item strong {
  color: var(--ink);
}

.gate-item p {
  margin: 0;
  color: var(--muted);
  line-height: 1.4;
}

.panel {
  background: var(--surface);
  border: 1px solid var(--line);
  padding: 18px;
}

.panel.compact {
  padding: 16px;
}

.panel h3 {
  margin-bottom: 14px;
}

label {
  display: block;
  margin: 14px 0 6px;
  color: var(--muted);
  font-size: 0.88rem;
  font-weight: 700;
}

input,
select,
textarea {
  width: 100%;
  min-height: 42px;
  padding: 9px 10px;
  background: #fff;
  color: var(--ink);
}

textarea {
  resize: vertical;
}

.hint {
  color: var(--muted);
  font-size: 0.9rem;
  line-height: 1.45;
}

.secondary-action {
  width: 100%;
  min-height: 42px;
  margin-top: 12px;
  padding: 9px 12px;
  background: var(--ink);
  color: white;
  border: 1px solid var(--ink);
  cursor: pointer;
  text-align: center;
}

.secondary-action.inline {
  width: auto;
  min-width: 150px;
  margin-top: 0;
}

.inline-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  align-items: center;
  margin-top: 14px;
}

.primary-action {
  min-height: 48px;
  padding: 12px 16px;
  color: white;
  background: var(--brand);
  border: 1px solid var(--brand);
  cursor: pointer;
  font-weight: 800;
}

.brand-preview {
  display: grid;
  grid-template-columns: 72px 1fr;
  gap: 12px;
  align-items: center;
  margin-top: 14px;
  padding: 10px;
  background: #fff;
  border: 1px solid var(--line);
}

.brand-preview img {
  width: 72px;
  height: 48px;
  object-fit: contain;
}

.case-command {
  border-top: 4px solid var(--navy);
}

.case-command-status {
  display: flex;
  gap: 10px;
  align-items: center;
  min-height: 38px;
  padding: 8px 10px;
  background: #f4f7fa;
  border: 1px solid var(--line);
}

.case-command dl {
  display: grid;
  gap: 1px;
  margin: 12px 0 0;
  background: var(--line);
  border: 1px solid var(--line);
}

.case-command div {
  min-width: 0;
  padding: 9px 10px;
  background: #fff;
}

.case-command dt {
  color: var(--muted);
  font-size: 0.72rem;
  font-weight: 850;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.case-command dd {
  margin: 5px 0 0;
  font-weight: 750;
  overflow-wrap: anywhere;
}

.brand-placeholder {
  display: grid;
  place-items: center;
  width: 56px;
  height: 42px;
  border: 1px solid currentColor;
  font-weight: 800;
  letter-spacing: 0.08em;
}

.nav-tabs {
  display: grid;
  gap: 8px;
}

.nav-tabs button,
.report-actions button {
  min-height: 44px;
  padding: 10px 14px;
  background: var(--surface);
  color: var(--ink);
  border: 1px solid var(--line);
  cursor: pointer;
  text-align: left;
}

.nav-tabs button.active,
.report-actions button {
  background: var(--brand);
  color: white;
  border-color: var(--brand);
}

.report-actions button:disabled {
  cursor: not-allowed;
  opacity: 0.55;
}

.section-heading {
  margin-bottom: 20px;
}

.section-heading p:not(.eyebrow) {
  max-width: 760px;
  color: var(--muted);
  line-height: 1.55;
}

.workspace-section {
  display: grid;
  gap: 18px;
}

.grid {
  display: grid;
  gap: 18px;
}

.grid.two {
  grid-template-columns: repeat(2, minmax(0, 1fr));
}

.input-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 16px;
}

.instrument-list,
.source-list {
  display: grid;
  gap: 12px;
}

.instrument-row,
.source-row {
  display: grid;
  grid-template-columns: 1fr minmax(120px, 160px);
  gap: 12px;
  align-items: start;
  padding: 12px 0;
  border-bottom: 1px solid var(--line);
}

.instrument-row:last-child,
.source-row:last-child {
  border-bottom: 0;
}

.instrument-row p,
.source-row p {
  margin: 5px 0 0;
  color: var(--muted);
  line-height: 1.45;
}

.source-row a {
  display: block;
  margin-top: 5px;
  color: var(--brand);
  overflow-wrap: anywhere;
}

.quality-box {
  display: grid;
  gap: 6px;
  margin: 0 0 18px;
  padding: 14px;
  color: var(--ink);
  background: var(--surface-2);
  border-left: 5px solid var(--line);
}

.quality-box.ready {
  border-left-color: #1f7a3a;
}

.quality-box.warning {
  border-left-color: #b06a00;
}

.quality-box.blocked {
  border-left-color: #9f1d1d;
}

.upload-summary {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  align-items: start;
  margin-bottom: 16px;
}

.document-workflow {
  display: grid;
  gap: 16px;
}

.intake-steps {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 1px;
  background: var(--line);
  border: 1px solid var(--line);
}

.intake-step {
  display: grid;
  gap: 7px;
  min-height: 128px;
  padding: 14px;
  background: #fff;
  border-top: 5px solid var(--line);
}

.intake-step.ready {
  border-top-color: #1f7a3a;
  background: #fbfffa;
}

.intake-step.warning {
  border-top-color: #b06a00;
  background: #fffaf0;
}

.intake-step.blocked {
  border-top-color: #9f1d1d;
  background: #fff7f4;
}

.intake-step.neutral {
  border-top-color: #233e68;
  background: #f7f9fc;
}

.intake-step span {
  display: grid;
  place-items: center;
  width: 32px;
  height: 32px;
  color: white;
  background: var(--navy);
  font-size: 0.8rem;
  font-weight: 900;
}

.intake-step strong {
  color: var(--ink);
}

.intake-step p {
  margin: 0;
  color: var(--muted);
  line-height: 1.4;
}

.upload-summary .hint {
  margin: 6px 0 0;
}

.upload-summary > strong {
  min-width: 92px;
  padding: 8px 10px;
  color: var(--green);
  background: #e0f0dc;
  text-align: center;
}

.upload-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 14px;
}

.upload-card {
  display: grid;
  gap: 14px;
  align-content: start;
  min-height: 220px;
  padding: 16px;
  background: #fbfbfa;
  border: 1px solid var(--line);
}

.upload-card h4 {
  margin: 0;
  font-size: 1rem;
}

.upload-card p {
  margin: 6px 0 10px;
  color: var(--muted);
  line-height: 1.45;
}

.upload-status {
  display: inline-flex;
  min-height: 26px;
  align-items: center;
  padding: 3px 8px;
  font-size: 0.82rem;
  font-weight: 800;
}

.upload-status.ready {
  color: #155d20;
  background: #e0f0dc;
}

.upload-status.warning {
  color: #8a5600;
  background: #fff0c9;
}

.upload-status.blocked {
  color: #9b1200;
  background: #fbe1d0;
}

.file-button {
  display: inline-flex;
  width: fit-content;
  min-height: 38px;
  align-items: center;
  margin: 0;
  padding: 8px 12px;
  color: white;
  background: var(--brand);
  cursor: pointer;
}

.file-button.inline {
  background: var(--ink);
}

.file-input {
  position: absolute;
  width: 1px;
  height: 1px;
  opacity: 0;
  pointer-events: none;
}

.visually-hidden {
  position: absolute;
  width: 1px;
  height: 1px;
  overflow: hidden;
  clip: rect(0 0 0 0);
  white-space: nowrap;
  opacity: 0;
}

.success-message {
  color: #15611f;
  font-weight: 700;
}

.error-message {
  color: #9b1200;
  font-weight: 700;
}

.file-list {
  display: grid;
  gap: 8px;
  margin: 0;
  padding: 0;
  list-style: none;
}

.file-list li {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 8px;
  align-items: center;
  padding: 8px 10px;
  background: white;
  border: 1px solid var(--line);
}

.file-list span {
  min-width: 0;
  overflow-wrap: anywhere;
}

.file-list button {
  min-height: 30px;
  padding: 4px 8px;
  color: var(--muted);
  background: #fff;
  border: 1px solid var(--line);
  cursor: pointer;
}

.upload-warning {
  margin: 16px 0 0;
}

.recognition-review {
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto;
  gap: 18px;
  align-items: center;
  padding: 16px;
  background: #f4f7fa;
  border: 1px solid var(--line);
}

.recognition-review h3 {
  margin-bottom: 8px;
}

.recognition-review p:not(.eyebrow) {
  margin: 0 0 5px;
  color: var(--muted);
  line-height: 1.45;
}

.generator-panel,
.report-type-panel,
.generation-status {
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto;
  gap: 18px;
  align-items: center;
  margin-top: 18px;
  padding: 18px;
  background: var(--surface-2);
  border: 1px solid var(--line);
}

.report-type-panel,
.generation-status {
  margin-top: 0;
}

.report-type-panel select {
  min-width: 220px;
}

.generator-actions {
  display: grid;
  gap: 10px;
  align-content: center;
  justify-items: end;
}

.backend-status {
  display: grid;
  gap: 6px;
  margin-top: 12px;
  padding: 12px;
  color: var(--ink);
  background: #f4f7fa;
  border: 1px solid var(--line);
}

.readiness-checklist {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 8px;
  margin-top: 8px;
}

.readiness-check {
  display: grid;
  gap: 4px;
  padding: 10px;
  background: white;
  border: 1px solid var(--line);
  border-left: 4px solid #b06a00;
}

.readiness-check.fulfilled {
  border-left-color: #1f7a3a;
}

.readiness-check span {
  width: fit-content;
  padding: 2px 7px;
  color: #8a5600;
  background: #fff0c9;
  font-size: 0.78rem;
  font-weight: 800;
}

.readiness-check.fulfilled span {
  color: #155d20;
  background: #e0f0dc;
}

.readiness-check small {
  color: var(--muted);
  line-height: 1.35;
}

.generator-panel h3,
.report-type-panel h3,
.generation-status h3 {
  margin-bottom: 8px;
}

.generator-panel p,
.report-type-panel p,
.generation-status p {
  margin: 0 0 8px;
  color: var(--muted);
  line-height: 1.5;
}

.generator-panel small,
.report-type-panel small,
.generation-status small {
  color: var(--muted);
}

.checkbox-row {
  display: grid;
  grid-template-columns: 20px 1fr;
  gap: 10px;
  align-items: start;
  color: var(--ink);
}

.checkbox-row input {
  width: 18px;
  min-height: 18px;
  margin-top: 1px;
}

.table-wrap {
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
  min-width: 780px;
}

th,
td {
  padding: 12px;
  border: 1px solid var(--line);
  text-align: left;
  vertical-align: top;
}

th {
  background: var(--navy);
  color: white;
}

.evidence-pill,
.level-pill {
  display: inline-flex;
  align-items: center;
  min-height: 28px;
  padding: 4px 9px;
  font-weight: 700;
}

.evidence-pill.hoch,
.level-pill.hoch {
  background: #e0f0dc;
  color: #155d20;
}

.evidence-pill.mittel,
.level-pill.mittel {
  background: #d9eafd;
  color: #2f70b6;
}

.evidence-pill.niedrig,
.level-pill.niedrig {
  background: #fbe1d0;
  color: #9b1200;
}

.level-pill.zwiespältig {
  background: #fff0c9;
  color: #a45b00;
}

.check-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.check-grid p {
  color: var(--muted);
  line-height: 1.5;
}

.compact-checks {
  grid-template-columns: 1fr;
}

.anonymization-files {
  margin-top: 16px;
}

.anonymization-table {
  display: grid;
  gap: 10px;
}

.anonymization-row {
  display: grid;
  grid-template-columns: minmax(120px, 0.7fr) minmax(180px, 1fr) minmax(140px, 0.8fr) minmax(180px, 1fr) minmax(96px, auto);
  gap: 10px;
  align-items: end;
  padding: 12px;
  background: #fbfbfa;
  border: 1px solid var(--line);
}

.anonymization-row label {
  margin-top: 0;
}

.anonymization-downloads {
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto;
  gap: 18px;
  align-items: center;
  margin-top: 18px;
  padding: 18px;
  background: var(--surface-2);
  border: 1px solid var(--line);
}

.anonymization-downloads h3 {
  margin-bottom: 8px;
}

.anonymization-downloads p:not(.eyebrow) {
  margin: 0;
  color: var(--muted);
  line-height: 1.5;
}

.download-button-group {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  justify-content: flex-end;
}

.prompt-header {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  align-items: start;
  margin-bottom: 14px;
}

.prompt-header .hint {
  margin: 6px 0 0;
}

.research-workflow,
.report-quality-panel,
.feedback-guides-panel {
  display: grid;
  gap: 16px;
}

.coverage-grid,
.report-quality-grid,
.feedback-guide-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 10px;
}

.coverage-item,
.report-quality-item,
.feedback-guide-card,
.research-source-tile {
  display: grid;
  gap: 7px;
  padding: 14px;
  background: #fbfbfa;
  border: 1px solid var(--line);
  border-left: 5px solid var(--line);
}

.coverage-item.ready,
.report-quality-item.ready {
  border-left-color: #1f7a3a;
}

.coverage-item.warning,
.report-quality-item.warning {
  border-left-color: #b06a00;
}

.coverage-item.blocked,
.report-quality-item.blocked {
  border-left-color: #9f1d1d;
}

.coverage-item.neutral,
.report-quality-item.neutral {
  border-left-color: #233e68;
}

.coverage-item span,
.report-quality-item span,
.feedback-guide-card span {
  width: fit-content;
  min-height: 24px;
  padding: 3px 8px;
  color: var(--navy);
  background: #f4f7fa;
  font-size: 0.76rem;
  font-weight: 850;
}

.coverage-item.ready span,
.report-quality-item.ready span {
  color: #155d20;
  background: #e0f0dc;
}

.coverage-item.warning span,
.report-quality-item.warning span {
  color: #8a5600;
  background: #fff0c9;
}

.coverage-item.blocked span,
.report-quality-item.blocked span {
  color: #9b1200;
  background: #fbe1d0;
}

.coverage-item p,
.report-quality-item p,
.feedback-guide-card p,
.background-output-map p {
  margin: 0;
  color: var(--muted);
  line-height: 1.45;
}

.research-source-strip {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px;
}

.research-source-tile a {
  color: var(--brand);
  overflow-wrap: anywhere;
}

.feedback-guide-card {
  border-left-color: var(--navy);
}

.feedback-guide-card h4 {
  margin: 0;
  color: var(--navy);
}

.feedback-guide-card ul {
  margin: 6px 0 0;
  padding-left: 20px;
  color: var(--muted);
  line-height: 1.45;
}

.compiled-prompt {
  margin-top: 14px;
  border: 1px solid var(--line);
  background: #fbfbfa;
}

.compiled-prompt summary {
  cursor: pointer;
  padding: 12px 14px;
  color: var(--brand);
  font-weight: 800;
}

.compiled-prompt pre {
  max-height: 420px;
  margin: 0;
  overflow: auto;
  padding: 14px;
  border-top: 1px solid var(--line);
  color: #222;
  font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
  font-size: 0.82rem;
  line-height: 1.5;
  white-space: pre-wrap;
}

.report-builder {
  display: grid;
  gap: 14px;
}

.chapter-editor-list {
  display: grid;
  gap: 10px;
}

.chapter-editor-row {
  display: grid;
  grid-template-columns: 52px minmax(180px, 0.7fr) minmax(260px, 1.3fr) minmax(140px, 170px);
  gap: 12px;
  align-items: start;
  padding: 12px;
  background: #fbfbfa;
  border: 1px solid var(--line);
}

.chapter-editor-row label {
  margin-top: 0;
}

.chapter-number {
  display: grid;
  place-items: center;
  min-height: 42px;
  color: var(--brand);
  background: white;
  border: 1px solid var(--line);
  font-weight: 900;
}

.remove-button {
  width: 100%;
  min-height: 34px;
  margin-top: 8px;
  padding: 6px 8px;
  color: var(--muted);
  background: white;
  border: 1px solid var(--line);
  cursor: pointer;
}

.download-guide ol {
  margin: 8px 0 0;
  padding-left: 22px;
  color: var(--muted);
  line-height: 1.55;
}

.report-actions {
  display: flex;
  align-items: center;
  gap: 16px;
}

.report-preview {
  background: white;
  border: 1px solid var(--line);
  box-shadow: 0 12px 40px rgba(26, 26, 24, 0.08);
}

.report-cover {
  --brand-accent: var(--navy);
  display: grid;
  grid-template-rows: auto 1fr auto auto;
  gap: 40px;
  min-height: 920px;
  padding: 56px 64px 36px;
  border-bottom: 1px solid var(--line);
  background:
    linear-gradient(90deg, var(--brand-accent) 0 10px, transparent 10px),
    white;
}

.cover-brand {
  display: flex;
  justify-content: flex-end;
}

.cover-logo {
  width: 210px;
  max-height: 120px;
  object-fit: contain;
}

.cover-logo-placeholder {
  display: grid;
  place-items: center;
  width: 240px;
  min-height: 90px;
  padding: 18px;
  color: var(--muted);
  border: 1px solid var(--line);
  text-align: center;
}

.cover-content {
  align-self: center;
  max-width: 760px;
}

.cover-content h2 {
  margin-top: 14px;
  color: var(--navy);
  font-size: clamp(2.2rem, 4vw, 4.25rem);
  line-height: 1.05;
}

.cover-subtitle {
  margin-top: 22px;
  color: var(--muted);
  font-size: 1.2rem;
}

.cover-meta {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1px;
  margin: 0;
  background: var(--line);
  border: 1px solid var(--line);
}

.cover-meta div {
  min-height: 86px;
  padding: 16px;
  background: white;
}

.cover-meta dt {
  color: var(--muted);
  font-size: 0.78rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.cover-meta dd {
  margin: 8px 0 0;
  font-size: 1.05rem;
}

.cover-footer {
  display: flex;
  justify-content: space-between;
  gap: 20px;
  color: var(--muted);
  font-size: 0.9rem;
}

.report-toc {
  min-height: 920px;
  padding: 44px 48px;
  border-bottom: 1px solid var(--line);
}

.report-toc h2 {
  margin-bottom: 28px;
  color: var(--navy);
  font-size: 2.4rem;
}

.toc-list {
  display: grid;
  border-top: 1px solid var(--line);
}

.toc-row {
  display: grid;
  grid-template-columns: 58px 1fr 86px;
  gap: 18px;
  align-items: start;
  padding: 16px 0;
  border-bottom: 1px solid var(--line);
}

.toc-row > span {
  color: var(--brand);
  font-weight: 800;
  letter-spacing: 0.08em;
}

.toc-row p {
  margin: 4px 0 0;
  color: var(--muted);
  line-height: 1.45;
}

.toc-row em {
  color: var(--muted);
  font-size: 0.82rem;
  font-style: normal;
  text-align: right;
}

.report-header,
.report-footer {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  align-items: center;
  padding: 20px 24px;
  border-bottom: 1px solid var(--line);
}

.report-logo {
  width: 72px;
  height: 72px;
  object-fit: contain;
}

.executive-band {
  padding: 24px;
  background: var(--navy);
  color: white;
}

.executive-band h3 {
  margin-bottom: 14px;
  font-size: 1.5rem;
}

.executive-band p {
  max-width: 1100px;
  font-size: 1.12rem;
  line-height: 1.55;
}

.metrics {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  border-bottom: 1px solid var(--line);
}

.metric-tile {
  display: grid;
  gap: 6px;
  justify-items: center;
  padding: 20px;
  text-align: center;
  border-right: 1px solid var(--line);
}

.metric-tile:last-child {
  border-right: 0;
}

.metric-tile strong {
  color: var(--green);
  font-size: 2rem;
}

.metric-tile small {
  color: var(--muted);
}

.synthesis-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
}

.synthesis-block {
  min-height: 220px;
  padding: 22px;
  border-right: 1px solid var(--line);
  border-bottom: 1px solid var(--line);
}

.synthesis-block.blue {
  background: var(--blue-soft);
}

.synthesis-block.green {
  background: var(--green-soft);
}

.synthesis-block.amber {
  background: var(--amber-soft);
}

.synthesis-block.purple {
  background: var(--purple-soft);
}

.synthesis-block ul {
  margin: 14px 0 0;
  padding-left: 22px;
  line-height: 1.5;
}

.report-section {
  padding: 24px;
  border-bottom: 1px solid var(--line);
}

.report-section h3 {
  margin-bottom: 14px;
}

.report-section.split {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 24px;
}

.report-section p {
  line-height: 1.6;
}

.intelligence-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 14px;
}

.intelligence-grid article {
  min-height: 170px;
  padding: 16px;
  background: #fafafa;
  border: 1px solid rgba(26, 26, 24, 0.18);
}

.intelligence-grid h4 {
  margin: 0 0 10px;
  color: var(--navy);
}

.intelligence-grid strong {
  display: inline-flex;
  min-height: 34px;
  align-items: center;
  padding: 5px 10px;
  color: #155d20;
  background: #e0f0dc;
}

.intelligence-grid p,
.intelligence-grid li {
  color: var(--muted);
  line-height: 1.5;
}

.intelligence-grid ul {
  margin: 0;
  padding-left: 20px;
}

.report-footer {
  border-bottom: 0;
  border-top: 1px solid var(--line);
  color: var(--muted);
  font-size: 0.86rem;
}

[data-branding="roedter"] .executive-band {
  background: var(--brand);
}

[data-branding="slup"] .eyebrow {
  color: #233e68;
}

[data-branding="slup"] .executive-band {
  background: #233e68;
}

[data-branding="slup"] .report-header {
  border-top: 5px solid #10a8c7;
}

[data-branding="chefaerzte"] .executive-band,
[data-branding="ypc"] .executive-band {
  background: #3b3b3b;
}

@media (max-width: 980px) {
  .workspace {
    grid-template-columns: 1fr;
    width: 100%;
    max-width: 100%;
    padding: 16px;
    overflow-x: hidden;
  }

  .content {
    order: -1;
    max-width: 100%;
    overflow-x: hidden;
  }

  .topbar {
    position: static;
    align-items: flex-start;
    flex-direction: column;
  }

  .grid.two,
  .dashboard-hero,
  .dashboard-kpis,
  .workflow-strip,
  .intake-steps,
  .coverage-grid,
  .report-quality-grid,
  .feedback-guide-grid,
  .research-source-strip,
  .next-action-bar,
  .case-facts,
  .gate-list,
  .input-grid,
  .upload-grid,
  .check-grid,
  .prompt-header,
  .chapter-editor-row,
  .generator-panel,
  .recognition-review,
  .report-type-panel,
  .generation-status,
  .anonymization-row,
  .anonymization-downloads,
  .metrics,
  .synthesis-grid,
  .report-section.split,
  .cover-meta,
  .intelligence-grid {
    grid-template-columns: 1fr;
  }

  .instrument-row,
  .source-row,
  .toc-row {
    grid-template-columns: 1fr;
  }

  .report-cover,
  .report-toc {
    min-height: auto;
    padding: 28px 22px;
  }

  .cover-brand {
    justify-content: flex-start;
  }
}

@media print {
  body {
    background: white;
  }

  .topbar,
  .sidebar,
  .section-heading,
  .report-actions,
  .skip-link {
    display: none;
  }

  .workspace {
    display: block;
    padding: 0;
  }

  .report-preview {
    border: 0;
    box-shadow: none;
  }

  .report-cover,
  .report-toc {
    min-height: 100vh;
    page-break-after: always;
  }

  .report-header,
  .executive-band,
  .metrics,
  .synthesis-grid,
  .report-section,
  .report-footer {
    page-break-inside: avoid;
  }
}
</style>
