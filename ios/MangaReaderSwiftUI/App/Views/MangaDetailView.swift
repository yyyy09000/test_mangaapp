import SwiftUI

struct MangaDetailView: View {
    let manga: Manga

    @State private var chapters: [Chapter] = []
    @State private var isLoading = false
    @State private var errorMessage: String?

    var body: some View {
        List {
            Section {
                VStack(alignment: .leading, spacing: 8) {
                    Text(manga.title).font(.title2).fontWeight(.semibold)
                    if let description = manga.description, !description.isEmpty {
                        Text(description).font(.body)
                    } else {
                        Text("説明はありません").foregroundStyle(.secondary)
                    }
                }
                .padding(.vertical, 4)
            }

            Section("話一覧") {
                if isLoading && chapters.isEmpty {
                    ProgressView()
                } else if let errorMessage {
                    Text(errorMessage).foregroundStyle(.secondary)
                } else if chapters.isEmpty {
                    Text("話がありません").foregroundStyle(.secondary)
                } else {
                    ForEach(chapters) { chapter in
                        NavigationLink {
                            ChapterReaderView(mangaSlug: manga.slug, chapterID: chapter.id, title: chapterTitle(chapter))
                        } label: {
                            VStack(alignment: .leading, spacing: 2) {
                                Text(chapterTitle(chapter)).font(.headline)
                                Text("chapterId: \(chapter.id)").font(.caption).foregroundStyle(.secondary)
                            }
                        }
                    }
                }
            }
        }
        .navigationTitle(manga.title)
        .navigationBarTitleDisplayMode(.inline)
        .task {
            await loadChapters()
        }
        .refreshable {
            await loadChapters()
        }
    }

    private func loadChapters() async {
        isLoading = true
        errorMessage = nil
        do {
            chapters = try await APIClient.fetchChapters(slug: manga.slug)
        } catch {
            errorMessage = String(describing: error)
        }
        isLoading = false
    }

    private func chapterTitle(_ chapter: Chapter) -> String {
        if let title = chapter.title, !title.isEmpty {
            return "第\(chapter.number)話 \(title)"
        }
        return "第\(chapter.number)話"
    }
}

#Preview {
    NavigationStack {
        MangaDetailView(manga: Manga(id: 1, title: "サンプル", slug: "sample", description: "説明", coverImageURL: nil))
    }
}

