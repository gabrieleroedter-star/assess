import type { AdPersonamRow, Recommendation, ReportType } from '../shared/types/prototype'

export function safeFilePart(value: string) {
  return value
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/(^-|-$)/g, '')
    .slice(0, 48) || 'case'
}

export function adPersonamJudgement(row: AdPersonamRow) {
  const delta = row.ist - row.soll

  if (delta >= 6) {
    return 'Uebertrifft'
  }

  if (delta >= -5) {
    return 'Erfuellt'
  }

  if (delta >= -10) {
    return 'Knapp unter'
  }

  return 'Kritische Luecke'
}

export function buildExecutiveHeadline(reportType: ReportType, recommendation: Recommendation) {
  if (reportType === 'development') {
    return 'Entwicklungspotenzial vorhanden - mit klar priorisierten Hebeln'
  }

  if (reportType === 'teamfit') {
    return 'Teampassung mit starker Substanz - Schnittstellenwirkung gezielt klaeren'
  }

  if (recommendation === 'Ja') {
    return 'Führungspotenzial vorhanden - Empfehlung'
  }

  if (recommendation === 'Ja, aber') {
    return 'Führungspotenzial vorhanden - mit klarer Entwicklungsperspektive'
  }

  if (recommendation === 'Nein, ausser') {
    return 'Aktuell nicht passend - ausser bei klaren Entwicklungsbedingungen'
  }

  return 'Für diese Rolle aktuell nicht empfohlen'
}

export function buildReportLeadText(reportType: ReportType, subjectKey: string, role: string) {
  if (reportType === 'development') {
    return `${subjectKey} verfuegt ueber eine tragfaehige analytische und operative Basis. Der Bericht priorisiert Entwicklungsfelder, Lernhebel und konkrete Unterstuetzung fuer die naechste Fuehrungsstufe im Kontext ${role}.`
  }

  if (reportType === 'teamfit') {
    return `${subjectKey} bringt ein starkes analytisches Fundament und hohe Verbindlichkeit ein. Fuer die Teampassung sind Sichtbarkeit, Mobilisierung, Konfliktverhalten und Schnittstellenwirkung im Kontext ${role} gezielt zu pruefen.`
  }

  return `${subjectKey} zeigt ein starkes analytisches und operatives Fundament. Die entscheidenden Entwicklungsfelder liegen in Sichtbarkeit, Mobilisierung und konsequenter Fuehrungswirkung im Rollenkontext ${role}.`
}
