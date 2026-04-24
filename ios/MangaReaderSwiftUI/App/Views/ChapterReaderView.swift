import SwiftUI

struct ChapterReaderView: View {
    let mangaSlug: String
    let chapterID: Int
    let title: String

    @State private var chapter: Chapter?
    @State private var isLoading = false
    @State private var errorMessage: String?

    var body: some View {
        ScrollView {
            LazyVStack(spacing: 12) {
                if isLoading && chapter == nil {
                    ProgressView().padding(.top, 24)
                } else if let errorMessage {
                    ContentUnavailableView("読み込みに失敗しました", systemImage: "exclamationmark.triangle", description: Text(errorMessage))
                        .padding(.top, 24)
                } else if let pages = chapter?.pages, !pages.isEmpty {
                    ForEach(pages) { page in
                        AsyncImage(url: page.imageURL) { phase in
                            switch phase {
                            case .empty:
                                ZStack {
                                    RoundedRectangle(cornerRadius: 12).fill(.gray.opacity(0.15))
                                    ProgressView()
                                }
                                .frame(maxWidth: .infinity)
                                .frame(height: 420)
                            case .success(let image):
                                image
                                    .resizable()
                                    .scaledToFit()
                                    .clipShape(RoundedRectangle(cornerRadius: 12))
                            case .failure:
                                ZStack {
                                    RoundedRectangle(cornerRadius: 12).fill(.gray.opacity(0.15))
                                    Image(systemName: "photo")
                                }
                                .frame(maxWidth: .infinity)
                                .frame(height: 420)
                            @unknown default:
                                EmptyView()
                            }
                        }
                        .padding(.horizontal, 12)
                    }
                } else {
                    ContentUnavailableView("ページがありません", systemImage: "doc.text.image")
                        .padding(.top, 24)
                }
            }
            .padding(.vertical, 12)
        }
        .navigationTitle(title)
        .navigationBarTitleDisplayMode(.inline)
        .task {
            await load()
        }
        .refreshable {
            await load()
        }
    }

    private func load() async {
        isLoading = true
        errorMessage = nil
        do {
            chapter = try await APIClient.fetchChapter(slug: mangaSlug, chapterID: chapterID)
        } catch {
            errorMessage = String(describing: error)
        }
        isLoading = false
    }
}

#Preview {
    NavigationStack {
        ChapterReaderView(mangaSlug: "sample", chapterID: 1, title: "第1話")
    }
}

