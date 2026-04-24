import Foundation

struct Manga: Decodable, Identifiable, Hashable {
    let id: Int
    let title: String
    let slug: String
    let description: String?
    let coverImageURL: URL?

    enum CodingKeys: String, CodingKey {
        case id
        case title
        case slug
        case description
        case coverImageURL = "cover_image_url"
    }
}

struct Chapter: Decodable, Identifiable, Hashable {
    let id: Int
    let mangaID: Int
    let number: Int
    let title: String?
    let pages: [Page]?

    enum CodingKeys: String, CodingKey {
        case id
        case mangaID = "manga_id"
        case number
        case title
        case pages
    }
}

struct Page: Decodable, Identifiable, Hashable {
    let id: Int
    let chapterID: Int
    let number: Int
    let imageURL: URL
    let width: Int?
    let height: Int?

    enum CodingKeys: String, CodingKey {
        case id
        case chapterID = "chapter_id"
        case number
        case imageURL = "image_url"
        case width
        case height
    }
}

/// Laravelの Resource::collection は { data: [...] } 形式
struct LaravelCollection<T: Decodable>: Decodable {
    let data: [T]
}

/// Laravelの単体 Resource は { data: {...} } 形式（デフォルト）
struct LaravelSingle<T: Decodable>: Decodable {
    let data: T
}

