import type { BrandingId, CaseMeta, ReportChapter, ReportType } from '../shared/types/prototype'

export interface PrototypeExportState {
  version: 1
  exportedAt: string
  note: string
  selectedBranding: BrandingId
  selectedReportType: ReportType
  caseMeta: CaseMeta
  reportChapters: ReportChapter[]
}

interface BuildPrototypeExportStateInput {
  selectedBranding: BrandingId
  selectedReportType: ReportType
  caseMeta: CaseMeta
  reportChapters: ReportChapter[]
  exportedAt?: string
}

const brandingIds: BrandingId[] = ['slup', 'roedter', 'chefaerzte', 'ypc']
const reportTypes: ReportType[] = ['selection', 'development', 'teamfit']

export function buildPrototypeExportState(input: BuildPrototypeExportStateInput): PrototypeExportState {
  return {
    version: 1,
    exportedAt: input.exportedAt ?? new Date().toISOString(),
    note: 'Safe prototype state: excludes uploaded document contents, raw assessment text, original anonymization entities, and private anonymization keys.',
    selectedBranding: input.selectedBranding,
    selectedReportType: input.selectedReportType,
    caseMeta: { ...input.caseMeta },
    reportChapters: input.reportChapters.map(chapter => ({ ...chapter })),
  }
}

export function parsePrototypeExportState(value: unknown): PrototypeExportState | null {
  if (!value || typeof value !== 'object') {
    return null
  }

  const candidate = value as Partial<PrototypeExportState>
  const caseMeta = candidate.caseMeta

  if (
    candidate.version !== 1
    || !brandingIds.includes(candidate.selectedBranding as BrandingId)
    || !reportTypes.includes(candidate.selectedReportType as ReportType)
    || !caseMeta
    || typeof caseMeta.title !== 'string'
    || typeof caseMeta.subjectKey !== 'string'
    || typeof caseMeta.role !== 'string'
    || typeof caseMeta.organization !== 'string'
    || !Array.isArray(candidate.reportChapters)
  ) {
    return null
  }

  const reportChapters = candidate.reportChapters
    .filter((chapter): chapter is ReportChapter => {
      return Boolean(
        chapter
        && typeof chapter.number === 'string'
        && typeof chapter.title === 'string'
        && typeof chapter.purpose === 'string'
        && (chapter.state === 'befuellt' || chapter.state === 'vorbereitet'),
      )
    })

  if (!reportChapters.length) {
    return null
  }

  return {
    version: 1,
    exportedAt: typeof candidate.exportedAt === 'string' ? candidate.exportedAt : '',
    note: typeof candidate.note === 'string' ? candidate.note : '',
    selectedBranding: candidate.selectedBranding as BrandingId,
    selectedReportType: candidate.selectedReportType as ReportType,
    caseMeta: {
      title: caseMeta.title,
      subjectKey: caseMeta.subjectKey,
      role: caseMeta.role,
      organization: caseMeta.organization,
    },
    reportChapters,
  }
}
