import SwiftUI

struct MangaListView: View {
    @State private var mangas: [Manga] = []
    @State private var isLoading = false
    @State private var errorMessage: String?

    var body: some View {
        NavigationStack {
            Group {
                if isLoading && mangas.isEmpty {
                    ProgressView()
                } else if let errorMessage {
                    ContentUnavailableView("読み込みに失敗しました", systemImage: "exclamationmark.triangle", description: Text(errorMessage))
                } else if mangas.isEmpty {
                    ContentUnavailableView("作品がありません", systemImage: "book")
                } else {
                    List(mangas) { manga in
                        NavigationLink(value: manga) {
                            HStack(spacing: 12) {
                                CoverImage(url: manga.coverImageURL)
                                VStack(alignment: .leading, spacing: 4) {
                                    Text(manga.title).font(.headline)
                                    Text(manga.slug).font(.caption).foregroundStyle(.secondary)
                                }
                            }
                        }
                    }
                    .listStyle(.plain)
                }
            }
            .navigationTitle("漫画")
            .navigationDestination(for: Manga.self) { manga in
                MangaDetailView(manga: manga)
            }
            .task {
                await reload()
            }
            .refreshable {
                await reload()
            }
        }
    }

    private func reload() async {
        isLoading = true
        errorMessage = nil
        do {
            mangas = try await APIClient.fetchMangas()
        } catch {
            errorMessage = String(describing: error)
        }
        isLoading = false
    }
}

private struct CoverImage: View {
    let url: URL?

    var body: some View {
        AsyncImage(url: url) { phase in
            switch phase {
            case .empty:
                Rectangle().fill(.gray.opacity(0.2))
                    .overlay { ProgressView() }
            case .success(let image):
                image.resizable().scaledToFill()
            case .failure:
                Rectangle().fill(.gray.opacity(0.2))
                    .overlay { Image(systemName: "photo") }
            @unknown default:
                Rectangle().fill(.gray.opacity(0.2))
            }
        }
        .frame(width: 54, height: 72)
        .clipShape(RoundedRectangle(cornerRadius: 8))
    }
}

#Preview {
    MangaListView()
}

