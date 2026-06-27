export type Workspace = 'assessment' | 'anonymize' | 'research' | 'reports'
export type BrandingId = 'slup' | 'roedter' | 'chefaerzte' | 'ypc'
export type Recommendation = 'Ja' | 'Ja, aber' | 'Nein, ausser' | 'Nein'
export type Evidence = 'hoch' | 'mittel' | 'niedrig'
export type ReportType = 'selection' | 'development' | 'teamfit'
export type ExportFormat = 'pdf' | 'docx' | 'html'
export type EntityType = 'person' | 'organization' | 'role' | 'location' | 'date' | 'other'
export type DashboardStatus = 'ready' | 'warning' | 'blocked' | 'neutral'

export interface BrandingProfile {
  id: BrandingId
  name: string
  status: 'aktiv' | 'reserviert'
  description: string
  icon?: string
  accent: string
}

export interface Instrument {
  name: string
  status: 'vorhanden' | 'fehlt'
  summary: string
}

export interface Metric {
  label: string
  value: string
  detail: string
}

export interface SynthesisBlock {
  title: string
  tone: string
  bullets: string[]
}

export interface ReadinessCheck {
  id: string
  label: string
  status: 'fulfilled' | 'missing'
  detail: string
}

export interface CompetencyFinding {
  competence: string
  requirement: string
  finding: string
  level: 'Hoch' | 'Mittel' | 'Niedrig' | 'Zwiespältig' | 'Offen' | 'Zu pruefen'
  evidence?: string[]
  evidence_sources?: string[]
  evidence_count?: number
  confidence?: 'hoch' | 'mittel' | 'niedrig' | 'offen'
}

export interface AdPersonamRow {
  area: string
  soll: number
  ist: number
}

export interface ResearchSource {
  title: string
  url: string
  type: string
  relevance: Evidence
}

export interface UploadSlot {
  id: string
  label: string
  description: string
  accepted: string
  required: boolean
  files: string[]
}

export interface AnonymizationEntity {
  id: number
  type: EntityType
  original: string
  replacement: string
  note: string
}

export interface ProfileAccount {
  id: string
  label: string
  subjectKey: string
  role: string
  organization: string
  status: 'Entwurf' | 'In Bearbeitung' | 'Freigegeben'
}

export interface ReportChapter {
  number: string
  title: string
  purpose: string
  state: 'befuellt' | 'vorbereitet'
}

export interface ReportTypeOption {
  id: ReportType
  label: string
  title: string
  description: string
  audience: string
}

export interface CaseMeta {
  title: string
  subjectKey: string
  role: string
  organization: string
}

export interface DashboardKpi {
  label: string
  value: string
  detail: string
  status: DashboardStatus
}

export interface DashboardStep {
  id: Workspace
  label: string
  detail: string
  status: DashboardStatus
}

export interface DashboardAction {
  label: string
  workspace: Workspace
  kind: 'navigate' | 'generate' | 'export'
}

export interface DashboardGate {
  label: string
  detail: string
  status: DashboardStatus
}

export interface DocumentWorkflowStep {
  number: string
  title: string
  detail: string
  status: DashboardStatus
}

export interface ResearchCoverageItem {
  label: string
  detail: string
  status: DashboardStatus
}

export interface ReportQualityItem {
  label: string
  detail: string
  status: DashboardStatus
}

export interface FeedbackGuideCard {
  title: string
  audience: string
  body: string
  checkpoints: string[]
}
