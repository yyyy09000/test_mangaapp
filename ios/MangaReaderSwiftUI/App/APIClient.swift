import Foundation

enum APIError: Error {
    case invalidURL
    case invalidResponse
}

final class APIClient {
    /// ここを環境に合わせて変更
    /// - iOSシミュレータ: http://127.0.0.1:8000
    /// - 実機: http://(MacのLAN IP):8000
    static let baseURL = URL(string: "http://127.0.0.1:8000")!

    static func fetchMangas() async throws -> [Manga] {
        let url = baseURL.appendingPathComponent("api/mangas")
        let (data, response) = try await URLSession.shared.data(from: url)
        guard let http = response as? HTTPURLResponse, (200..<300).contains(http.statusCode) else {
            throw APIError.invalidResponse
        }
        return try JSONDecoder().decode(LaravelCollection<Manga>.self, from: data).data
    }

    static func fetchManga(slug: String) async throws -> Manga {
        let url = baseURL.appendingPathComponent("api/mangas/\(slug)")
        let (data, response) = try await URLSession.shared.data(from: url)
        guard let http = response as? HTTPURLResponse, (200..<300).contains(http.statusCode) else {
            throw APIError.invalidResponse
        }
        return try JSONDecoder().decode(LaravelSingle<Manga>.self, from: data).data
    }

    static func fetchChapters(slug: String) async throws -> [Chapter] {
        let url = baseURL.appendingPathComponent("api/mangas/\(slug)/chapters")
        let (data, response) = try await URLSession.shared.data(from: url)
        guard let http = response as? HTTPURLResponse, (200..<300).contains(http.statusCode) else {
            throw APIError.invalidResponse
        }
        return try JSONDecoder().decode(LaravelCollection<Chapter>.self, from: data).data
    }

    static func fetchChapter(slug: String, chapterID: Int) async throws -> Chapter {
        let url = baseURL.appendingPathComponent("api/mangas/\(slug)/chapters/\(chapterID)")
        let (data, response) = try await URLSession.shared.data(from: url)
        guard let http = response as? HTTPURLResponse, (200..<300).contains(http.statusCode) else {
            throw APIError.invalidResponse
        }
        return try JSONDecoder().decode(LaravelSingle<Chapter>.self, from: data).data
    }
}

