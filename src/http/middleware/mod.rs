mod handle_inertia_requests;

use laravel::db;
use laravel::http::{Next, middleware};
use laravel::prelude::*;

pub use handle_inertia_requests::HandleInertiaRequests;

#[middleware]
pub async fn example_middleware(request: Request, next: Next) -> Response {
    next.run(request).await
}

#[middleware]
pub async fn log_server_errors(request: Request, next: Next) -> Response {
    let method = request.method().to_string();
    let path = request.path().to_string();
    let request_id = request.header("x-request-id").map(str::to_owned);
    let response = next.run(request).await;
    let status = response.status();

    if status.is_server_error() {
        let status_code = status.as_u16();
        tracing::error!(%method, %path, status = status_code, ?request_id, "HTTP server error");
        if let Err(error) = db::query!("INSERT INTO application_error_logs (status, method, path, request_id, created_at) VALUES ({status_code}, {method}, {path}, {request_id}, NOW())").insert().await {
            tracing::error!(%error, %method, %path, status = status_code, "Could not persist HTTP server error");
        }
    }

    response
}
