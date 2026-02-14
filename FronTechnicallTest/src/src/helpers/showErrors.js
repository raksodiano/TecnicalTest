export function extractLaravelErrors(error) {
  if (
    error.response &&
    error.response.status === 422 &&
    error.response.data.errors
  ) {
    const errors = error.response.data.errors;

    return Object.values(errors).flat();
  }

  return ["Ocurrió un error inesperado."];
}
