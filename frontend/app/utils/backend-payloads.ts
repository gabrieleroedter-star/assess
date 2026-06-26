import type { BrandingId, CaseMeta, ReportType } from '../shared/types/prototype'

export interface RawAssessmentInputs {
  roleProfile: string
  adPersonamSoll: string
  adPersonamIst: string
  hogan: string
  bip: string
}

export function buildCasePayload(caseMeta: CaseMeta, branding: BrandingId, reportType: ReportType) {
  return {
    title: caseMeta.title,
    subject_key: caseMeta.subjectKey,
    role: caseMeta.role,
    organization: caseMeta.organization,
    branding,
    report_type: reportType,
  }
}

export function buildAssessmentInputPayloads(rawInputs: RawAssessmentInputs) {
  const payloads = []

  if (rawInputs.roleProfile.trim()) {
    payloads.push({ kind: 'role_profile', text: `Rollenprofil / Zielrolle:\n${rawInputs.roleProfile}` })
  }

  if (rawInputs.adPersonamSoll.trim() || rawInputs.adPersonamIst.trim()) {
    payloads.push({ kind: 'adpersonam', text: `adPersonam Soll-Profil:\n${rawInputs.adPersonamSoll}\n\nadPersonam Ist-Profil:\n${rawInputs.adPersonamIst}` })
  }

  if (rawInputs.hogan.trim()) {
    payloads.push({ kind: 'hogan', text: `Hogan:\n${rawInputs.hogan}` })
  }

  if (rawInputs.bip.trim()) {
    payloads.push({ kind: 'bip', text: `BIP:\n${rawInputs.bip}` })
  }

  return payloads
}
